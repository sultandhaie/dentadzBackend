<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DentalPlan;
use App\Models\DentalPlanTreatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DentalPlanController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = DentalPlan::with(['patient', 'createdBy', 'treatments'])->where('clinic_id', $clinicId);

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $plans = $query->orderBy('created_date', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $plans->items(),
            'meta' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'created_by' => 'required|exists:users,id',
            'status' => 'nullable|in:Brouillon,Actif,En cours,Terminé,Annulé',
            'total_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'created_date' => 'required|date',
            'updated_date' => 'nullable|date|after_or_equal:created_date',
            'notes' => 'nullable|string',
            'treatments' => 'nullable|array',
            'treatments.*.treatment_id' => 'nullable|exists:treatments,id',
            'treatments.*.tooth_number' => 'required|integer|min:1|max:48',
            'treatments.*.treatment_name' => 'required|string|max:255',
            'treatments.*.category' => 'required|string|max:255',
            'treatments.*.dentist' => 'required|string|max:255',
            'treatments.*.duration' => 'nullable|string|max:50',
            'treatments.*.price' => 'required|numeric|min:0',
            'treatments.*.status' => 'nullable|in:À venir,En cours,Terminé,Annulé',
            'treatments.*.appointment_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        $treatmentsData = $data['treatments'] ?? [];
        unset($data['treatments']);

        $lastPlan = DentalPlan::orderBy('id', 'desc')->first();
        $nextId = $lastPlan ? $lastPlan->id + 1 : 1;
        $data['plan_code'] = 'PLN-' . now()->format('Y') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $data['balance'] = ($data['total_amount'] ?? 0) - ($data['discount'] ?? 0) - ($data['paid_amount'] ?? 0);

        $plan = DentalPlan::create($data);

        foreach ($treatmentsData as $treatmentData) {
            DentalPlanTreatment::create(array_merge($treatmentData, ['dental_plan_id' => $plan->id]));
        }

        return response()->json($plan->load(['patient', 'createdBy', 'treatments']), 201);
    }

    public function show(DentalPlan $dentalPlan)
    {
        return response()->json($dentalPlan->load(['patient', 'createdBy', 'treatments']));
    }

    public function update(Request $request, DentalPlan $dentalPlan)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'sometimes|exists:patients,id',
            'created_by' => 'sometimes|exists:users,id',
            'status' => 'nullable|in:Brouillon,Actif,En cours,Terminé,Annulé',
            'total_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'created_date' => 'sometimes|date',
            'updated_date' => 'nullable|date|after_or_equal:created_date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['balance'] = ($data['total_amount'] ?? $dentalPlan->total_amount) 
            - ($data['discount'] ?? $dentalPlan->discount) 
            - ($data['paid_amount'] ?? $dentalPlan->paid_amount);

        $dentalPlan->update($data);

        return response()->json($dentalPlan->load(['patient', 'createdBy', 'treatments']));
    }

    public function destroy(DentalPlan $dentalPlan)
    {
        $dentalPlan->delete();
        return response()->json(['message' => 'Dental plan deleted successfully']);
    }

    public function addTreatment(Request $request, DentalPlan $dentalPlan)
    {
        $validator = Validator::make($request->all(), [
            'treatment_id' => 'nullable|exists:treatments,id',
            'tooth_number' => 'required|integer|min:1|max:48',
            'treatment_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'dentist' => 'required|string|max:255',
            'duration' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'status' => 'nullable|in:À venir,En cours,Terminé,Annulé',
            'appointment_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $treatment = DentalPlanTreatment::create(array_merge($validator->validated(), ['dental_plan_id' => $dentalPlan->id]));

        // Update plan totals
        $dentalPlan->increment('total_amount', $treatment->price);
        $dentalPlan->increment('balance', $treatment->price);

        return response()->json($treatment, 201);
    }

    public function updateTreatment(Request $request, DentalPlan $dentalPlan, DentalPlanTreatment $treatment)
    {
        $validator = Validator::make($request->all(), [
            'treatment_id' => 'nullable|exists:treatments,id',
            'tooth_number' => 'sometimes|integer|min:1|max:48',
            'treatment_name' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:255',
            'dentist' => 'sometimes|string|max:255',
            'duration' => 'nullable|string|max:50',
            'price' => 'sometimes|numeric|min:0',
            'status' => 'nullable|in:À venir,En cours,Terminé,Annulé',
            'appointment_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $oldPrice = $treatment->price;
        $treatment->update($validator->validated());

        // Update plan totals if price changed
        if ($oldPrice != $treatment->price) {
            $dentalPlan->increment('total_amount', $treatment->price - $oldPrice);
            $dentalPlan->increment('balance', $treatment->price - $oldPrice);
        }

        return response()->json($treatment);
    }

    public function deleteTreatment(DentalPlan $dentalPlan, DentalPlanTreatment $treatment)
    {
        $price = $treatment->price;
        $treatment->delete();

        $dentalPlan->decrement('total_amount', $price);
        $dentalPlan->decrement('balance', $price);

        return response()->json(['message' => 'Treatment removed from plan']);
    }
}