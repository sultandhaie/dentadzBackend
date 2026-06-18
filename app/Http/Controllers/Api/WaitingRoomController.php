<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WaitingRoom;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WaitingRoomController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = WaitingRoom::with(['patient', 'appointment'])->where('clinic_id', $clinicId);

        // Always filter to today's entries
        $query->where(function ($q) {
            $q->whereDate('created_at', now()->toDateString())
              ->orWhereHas('appointment', function ($q2) {
                  $q2->whereDate('appointment_date', now()->toDateString());
              });
        });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('exclude_terminated')) {
            $query->whereNotIn('status', ['Terminé', 'Absent']);
        }

        if ($request->filled('completed_only')) {
            $query->whereIn('status', ['Terminé', 'Absent']);
        }

        $queue = $query->orderBy('queue_number', 'asc')
            ->paginate($request->get('per_page', 100));

        return response()->json([
            'data' => $queue->items(),
            'meta' => [
                'current_page' => $queue->currentPage(),
                'last_page' => $queue->lastPage(),
                'per_page' => $queue->perPage(),
                'total' => $queue->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'appointment_time' => 'required|string',
            'appointment_label' => 'required|string',
            'treatment' => 'required|string|max:255',
            'estimated_price' => 'nullable|numeric|min:0',
            'promote_to_prochain' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $promote = $data['promote_to_prochain'] ?? false;
        unset($data['promote_to_prochain']);

        $clinicId = auth()->user()->clinic_id;
        $data['clinic_id'] = $clinicId;

        $existing = WaitingRoom::where('clinic_id', $clinicId)
            ->where('patient_id', $data['patient_id'])
            ->whereNotIn('status', ['Terminé', 'Absent'])
            ->first();

        if ($existing) {
            if ($promote) {
                $existing->update(['status' => 'Prochain']);
            }
            return response()->json($existing->load(['patient', 'appointment']), 200);
        }

        $lastEntry = WaitingRoom::orderBy('queue_number', 'desc')->first();
        $data['queue_number'] = $lastEntry ? $lastEntry->queue_number + 1 : 1;
        $data['queue_code'] = 'WAIT-' . now()->format('Ymd') . '-' . str_pad($data['queue_number'], 3, '0', STR_PAD_LEFT);
        $data['status'] = $promote ? 'Prochain' : 'En attente';
        $data['waiting_time'] = '00:00';

        $entry = WaitingRoom::create($data);

        return response()->json($entry->load(['patient', 'appointment']), 201);
    }

    public function show(WaitingRoom $waitingRoom)
    {
        return response()->json($waitingRoom->load(['patient', 'appointment']));
    }

    public function update(Request $request, WaitingRoom $waitingRoom)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'sometimes|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'appointment_time' => 'sometimes|string',
            'appointment_label' => 'sometimes|string',
            'treatment' => 'sometimes|string|max:255',
            'waiting_time' => 'nullable|string',
            'status' => 'nullable|in:En attente,En consultation,Prochain,Terminé,Absent',
            'estimated_price' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $waitingRoom->update($validator->validated());

        return response()->json($waitingRoom->load(['patient', 'appointment']));
    }

    public function destroy(WaitingRoom $waitingRoom)
    {
        $queueNumber = $waitingRoom->queue_number;
        $waitingRoom->delete();

        // Reorder queue numbers
        WaitingRoom::where('queue_number', '>', $queueNumber)
            ->decrement('queue_number');

        return response()->json(['message' => 'Waiting room entry deleted successfully']);
    }

    public function callNext()
    {
        $clinicId = auth()->user()->clinic_id;
        $nextPatient = WaitingRoom::where('clinic_id', $clinicId)
            ->where(function ($q) {
                $q->where('status', 'En attente')
                  ->orWhere('status', 'Prochain');
            })
            ->orderBy('queue_number', 'asc')
            ->first();

        if ($nextPatient) {
            $nextPatient->update([
                'status' => 'Prochain',
                'waiting_time' => '00:00',
            ]);

            return response()->json($nextPatient->load(['patient', 'appointment']));
        }

        return response()->json(['message' => 'No patients waiting'], 404);
    }

    public function startConsultation(WaitingRoom $waitingRoom)
    {
        $clinicId = auth()->user()->clinic_id;
        if ($waitingRoom->clinic_id !== $clinicId) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $waitingRoom->update([
            'status' => 'En consultation',
            'waiting_time' => now()->format('H:i'),
        ]);

        return response()->json($waitingRoom->load(['patient', 'appointment']));
    }

    public function completeConsultation(WaitingRoom $waitingRoom)
    {
        $clinicId = auth()->user()->clinic_id;
        if ($waitingRoom->clinic_id !== $clinicId) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $waitingRoom->update([
            'status' => 'Terminé',
        ]);

        // Also mark the appointment as Terminé
        if ($waitingRoom->appointment_id) {
            Appointment::where('id', $waitingRoom->appointment_id)
                ->where('status', '!=', 'Terminé')
                ->update(['status' => 'Terminé']);
        }

        // Reorder queue numbers
        $queueNumber = $waitingRoom->queue_number;
        WaitingRoom::where('queue_number', '>', $queueNumber)
            ->decrement('queue_number');

        return response()->json($waitingRoom->load(['patient', 'appointment']));
    }

    public function markAbsent(WaitingRoom $waitingRoom)
    {
        $waitingRoom->update([
            'status' => 'Absent',
        ]);

        $queueNumber = $waitingRoom->queue_number;
        WaitingRoom::where('queue_number', '>', $queueNumber)
            ->decrement('queue_number');

        return response()->json($waitingRoom->load(['patient', 'appointment']));
    }

    public function resetQueue()
    {
        WaitingRoom::truncate();
        return response()->json(['message' => 'Queue reset successfully']);
    }

    public function stats()
    {
        $clinicId = auth()->user()->clinic_id;
        $today = now()->toDateString();

        $todayFilter = function ($q) use ($today) {
            $q->whereDate('created_at', $today)
              ->orWhereHas('appointment', function ($q2) use ($today) {
                  $q2->whereDate('appointment_date', $today);
              });
        };

        $base = function ($query) use ($clinicId, $todayFilter) {
            $query->where('clinic_id', $clinicId)->where($todayFilter);
        };

        $enAttente = WaitingRoom::where('status', 'En attente')->where($base)->count();
        $enConsultation = WaitingRoom::where('status', 'En consultation')->where($base)->count();
        $prochain = WaitingRoom::where('status', 'Prochain')->where($base)->count();
        $termine = WaitingRoom::where('status', 'Terminé')->where($base)->count();
        $absent = WaitingRoom::where('status', 'Absent')->where($base)->count();

        return response()->json([
            'en_attente' => $enAttente,
            'en_consultation' => $enConsultation,
            'prochain' => $prochain,
            'termine' => $termine,
            'absent' => $absent,
        ]);
    }
}