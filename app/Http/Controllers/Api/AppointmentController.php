<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = Appointment::with(['patient', 'dentist'])->where('clinic_id', $clinicId);

        if ($request->filled('date')) {
            $query->where('appointment_date', $request->date);
        }

        if ($request->filled('dentist_id')) {
            $query->where('dentist_id', $request->dentist_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        $appointments = $query->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $appointments->items(),
            'meta' => [
                'current_page' => $appointments->currentPage(),
                'last_page' => $appointments->lastPage(),
                'per_page' => $appointments->perPage(),
                'total' => $appointments->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'dentist_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'treatment' => 'required|string|max:255',
            'status' => 'nullable|in:Confirmé,En attente,En consultation,Terminé,Annulé,Absent,Reporté',
            'color' => 'nullable|string',
            'notes' => 'nullable|string',
            'room' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        $lastAppointment = Appointment::orderBy('id', 'desc')->first();
        $nextId = $lastAppointment ? $lastAppointment->id + 1 : 1;
        $data['appointment_code'] = 'RDV-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $appointment = Appointment::create($data);

        return response()->json($appointment->load(['patient', 'dentist']), 201);
    }

    public function show(Appointment $appointment)
    {
        return response()->json($appointment->load(['patient', 'dentist', 'payments', 'prescriptions', 'waitingRoomEntry']));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'sometimes|exists:patients,id',
            'dentist_id' => 'sometimes|exists:users,id',
            'appointment_date' => 'sometimes|date',
            'start_time' => 'sometimes',
            'end_time' => 'sometimes',
            'treatment' => 'sometimes|string|max:255',
            'status' => 'nullable|in:Confirmé,En attente,En consultation,Terminé,Annulé,Absent,Reporté',
            'color' => 'nullable|string',
            'notes' => 'nullable|string',
            'room' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $appointment->update($validator->validated());

        return response()->json($appointment->load(['patient', 'dentist']));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(['message' => 'Appointment deleted successfully']);
    }

    public function today()
    {
        $clinicId = auth()->user()->clinic_id;
        $appointments = Appointment::with(['patient', 'dentist'])
            ->where('clinic_id', $clinicId)
            ->whereDate('appointment_date', now()->toDateString())
            ->orderBy('start_time', 'asc')
            ->get();

        return response()->json($appointments);
    }

    public function stats()
    {
        $clinicId = auth()->user()->clinic_id;
        $today = now()->toDateString();
        $totalToday = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->count();
        $confirmed = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->where('status', 'Confirmé')->count();
        $enAttente = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->where('status', 'En attente')->count();
        $enConsultation = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->where('status', 'En consultation')->count();
        $termine = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->where('status', 'Terminé')->count();
        $annules = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', $today)->where('status', 'Annulé')->count();

        return response()->json([
            'total_today' => $totalToday,
            'confirmed' => $confirmed,
            'en_attente' => $enAttente,
            'en_consultation' => $enConsultation,
            'termine' => $termine,
            'annules' => $annules,
        ]);
    }
}