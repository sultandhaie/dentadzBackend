<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TreatmentController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = Treatment::where('clinic_id', $clinicId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $treatments = $query->orderBy('name', 'asc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $treatments->items(),
            'meta' => [
                'current_page' => $treatments->currentPage(),
                'last_page' => $treatments->lastPage(),
                'per_page' => $treatments->perPage(),
                'total' => $treatments->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Préventif,Diagnostic,Conservateur,Chirurgical,Orthodontie,Esthétique,Prothèse,Autre',
            'duration' => 'nullable|string|string|max:50',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:Actif,Inactif',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        $lastTreatment = Treatment::orderBy('id', 'desc')->first();
        $nextId = $lastTreatment ? $lastTreatment->id + 1 : 1;
        $data['code'] = 'TRT-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $treatment = Treatment::create($data);

        return response()->json($treatment, 201);
    }

    public function show(Treatment $treatment)
    {
        return response()->json($treatment);
    }

    public function update(Request $request, Treatment $treatment)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category' => 'sometimes|in:Préventif,Diagnostic,Conservateur,Chirurgical,Orthodontie,Esthétique,Prothèse,Autre',
            'duration' => 'nullable|string|max:50',
            'price' => 'sometimes|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:Actif,Inactif',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $treatment->update($validator->validated());

        return response()->json($treatment);
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return response()->json(['message' => 'Treatment deleted successfully']);
    }

    public function stats()
    {
        $clinicId = auth()->user()->clinicId;
        $total = Treatment::where('clinic_id', $clinicId)->count();
        $actifs = Treatment::where('clinic_id', $clinicId)->where('status', 'Actif')->count();
        $inactifs = Treatment::where('clinic_id', $clinicId)->where('status', 'Inactif')->count();

        // For now, we don't have usage/revenue tracking in Treatment model
        // These would need appointment/treatment relationships to calculate
        return response()->json([
            'total_treatments' => $total,
            'active_treatments' => $actifs,
            'inactive_treatments' => $inactifs,
            'used_this_month' => 0,
            'used_change_percent' => 0,
            'revenue' => 0,
            'popular_treatment_name' => null,
            'popular_treatment_percent' => 0,
        ]);
    }
}