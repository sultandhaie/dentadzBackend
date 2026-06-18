<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrescriptionController extends Controller
{
    public function stats()
    {
        $clinicId = auth()->user()->clinic_id;
        $query = Prescription::where('clinic_id', $clinicId);

        $total = $query->count();
        $delivered = (clone $query)->where('status', 'Active')->count();
        $pending = (clone $query)->where('status', 'Brouillon')->count();
        $expired = (clone $query)->where('status', 'Expirée')->count();
        $cancelled = (clone $query)->where('status', 'Annulée')->count();

        // Top medications
        $allMeds = (clone $query)->pluck('medications')->filter()->implode("\n");
        $medLines = collect(explode("\n", $allMeds))
            ->map(fn($line) => trim(explode(' - ', $line)[0] ?? $line))
            ->filter(fn($name) => $name !== '');

        $medCounts = $medLines->countBy()->sortDesc()->take(5);
        $totalMedCount = $medLines->count();
        $colors = ['bg-[#0F766E]', 'bg-[#2563EB]', 'bg-[#F59E0B]', 'bg-[#7C3AED]', 'bg-[#22C55E]'];
        $medKeys = $medCounts->keys()->values();
        $topMedications = $medCounts->map(function ($count, $name) use ($totalMedCount, $colors, $medKeys) {
            $index = $medKeys->search($name);
            return [
                'name' => $name,
                'count' => $count,
                'percent' => $totalMedCount > 0 ? round(($count / $totalMedCount) * 100) . '%' : '0%',
                'color' => $colors[$index] ?? 'bg-[#0F766E]',
            ];
        })->values();

        return response()->json([
            'total' => $total,
            'delivered' => $delivered,
            'pending' => $pending,
            'expired' => $expired,
            'cancelled' => $cancelled,
            'total_medications' => $totalMedCount,
            'top_medications' => $topMedications,
        ]);
    }

    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = Prescription::with(['patient', 'dentist', 'appointment'])->where('clinic_id', $clinicId);

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('dentist_id')) {
            $query->where('dentist_id', $request->dentist_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $prescriptions = $query->orderBy('prescribed_date', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $prescriptions->items(),
            'meta' => [
                'current_page' => $prescriptions->currentPage(),
                'last_page' => $prescriptions->lastPage(),
                'per_page' => $prescriptions->perPage(),
                'total' => $prescriptions->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'dentist_id' => 'required|exists:users,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'medications' => 'required|string',
            'instructions' => 'nullable|string',
            'prescribed_date' => 'required|date',
            'validity_date' => 'nullable|date|after_or_equal:prescribed_date',
            'status' => 'nullable|in:Brouillon,Active,Expirée,Annulée',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        $lastPrescription = Prescription::orderBy('id', 'desc')->first();
        $nextId = $lastPrescription ? $lastPrescription->id + 1 : 1;
        $data['prescription_code'] = 'ORD-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $prescription = Prescription::create($data);

        return response()->json($prescription->load(['patient', 'dentist', 'appointment']), 201);
    }

    public function show(Prescription $prescription)
    {
        return response()->json($prescription->load(['patient', 'dentist', 'appointment']));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'sometimes|exists:patients,id',
            'dentist_id' => 'sometimes|exists:users,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'medications' => 'sometimes|string',
            'instructions' => 'nullable|string',
            'prescribed_date' => 'sometimes|date',
            'validity_date' => 'nullable|date|after_or_equal:prescribed_date',
            'status' => 'nullable|in:Brouillon,Active,Expirée,Annulée',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $prescription->update($validator->validated());

        return response()->json($prescription->load(['patient', 'dentist', 'appointment']));
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return response()->json(['message' => 'Prescription deleted successfully']);
    }
}