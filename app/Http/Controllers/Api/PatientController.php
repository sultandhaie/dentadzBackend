<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PatientController extends Controller
{
    private function findByCode(string $patientCode): Patient
    {
        $clinicId = auth()->user()->clinic_id;
        $patient = Patient::where('patient_code', $patientCode)
            ->where('clinic_id', $clinicId)
            ->firstOrFail();
        return $patient;
    }

    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;

        $query = Patient::with(['assignedDentist', 'appointments' => function ($q) {
            $q->latest('appointment_date')->limit(1);
        }])->where('clinic_id', $clinicId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('patient_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dentist_id')) {
            $query->where('assigned_dentist_id', $request->dentist_id);
        }

        $patients = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $patients->items(),
            'meta' => [
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:Homme,Femme,Autre',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'status' => 'nullable|in:Actif,En traitement,Nouveau,En retard',
            'assigned_dentist_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        
        if (!empty($data['birth_date'])) {
            $data['age'] = \Carbon\Carbon::parse($data['birth_date'])->age;
        } elseif (!empty($data['age'])) {
            $data['birth_date'] = now()->subYears($data['age'])->format('Y-m-d');
        }

        $clinic = auth()->user()->clinic;
        $clinicPrefix = strtoupper(substr($clinic->slug, 0, 3));
        $clinicPatientCount = Patient::where('clinic_id', $data['clinic_id'])->count();
        $data['patient_code'] = 'P-' . $clinicPrefix . '-' . str_pad($clinicPatientCount + 1, 4, '0', STR_PAD_LEFT);

        $patient = Patient::create($data);

        return response()->json($patient->load('assignedDentist'), 201);
    }

    public function show(string $patientCode)
    {
        $patient = $this->findByCode($patientCode);
        return response()->json($patient->load(['assignedDentist', 'appointments', 'payments', 'prescriptions', 'dentalPlans']));
    }

    public function update(Request $request, string $patientCode)
    {
        $patient = $this->findByCode($patientCode);

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:Homme,Femme,Autre',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'status' => 'nullable|in:Actif,En traitement,Nouveau,En retard',
            'balance' => 'nullable|numeric',
            'assigned_dentist_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $patient->update($validator->validated());

        return response()->json($patient->load('assignedDentist'));
    }

    public function destroy(string $patientCode)
    {
        $patient = $this->findByCode($patientCode);

        $patient->delete();
        return response()->json(['message' => 'Patient deleted successfully']);
    }

    public function stats()
    {
        $clinicId = auth()->user()->clinic_id;
        $total = Patient::where('clinic_id', $clinicId)->count();
        $nouveaux = Patient::where('clinic_id', $clinicId)->where('status', 'Nouveau')->count();
        $enTraitement = Patient::where('clinic_id', $clinicId)->where('status', 'En traitement')->count();
        $actifs = Patient::where('clinic_id', $clinicId)->where('status', 'Actif')->count();
        $enRetard = Patient::where('clinic_id', $clinicId)->where('status', 'En retard')->count();
        $totalBalance = Patient::where('clinic_id', $clinicId)->sum('balance');

        return response()->json([
            'total' => $total,
            'nouveaux' => $nouveaux,
            'en_traitement' => $enTraitement,
            'actifs' => $actifs,
            'en_retard' => $enRetard,
            'total_balance' => $totalBalance,
        ]);
    }
}