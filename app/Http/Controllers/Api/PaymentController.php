<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = Payment::with(['patient', 'appointment'])->where('clinic_id', $clinicId);

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('payment_date', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => $payments->items(),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:Cash,BaridiMob,CCP,Chèque,Virement,Carte',
            'status' => 'nullable|in:Payé,Partiel,En attente,Annulé',
            'invoice_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'payment_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['clinic_id'] = auth()->user()->clinic_id;
        $lastPayment = Payment::orderBy('id', 'desc')->first();
        $nextId = $lastPayment ? $lastPayment->id + 1 : 1;
        $data['payment_code'] = 'PAY-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        $payment = Payment::create($data);

        // Update patient balance
        $patient = $payment->patient;
        $patient->decrement('balance', $payment->amount);

        return response()->json($payment->load(['patient', 'appointment']), 201);
    }

    public function show(Payment $payment)
    {
        return response()->json($payment->load(['patient', 'appointment']));
    }

    public function update(Request $request, Payment $payment)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'sometimes|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'amount' => 'sometimes|numeric|min:0',
            'method' => 'sometimes|in:Cash,BaridiMob,CCP,Chèque,Virement,Carte',
            'status' => 'nullable|in:Payé,Partiel,En attente,Annulé',
            'invoice_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'payment_date' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $payment->update($validator->validated());

        return response()->json($payment->load(['patient', 'appointment']));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully']);
    }

    public function stats()
    {
        $clinicId = auth()->user()->clinic_id;
        $totalReceived = Payment::where('clinic_id', $clinicId)->where('status', 'Payé')->sum('amount');
        $totalPending = Payment::where('clinic_id', $clinicId)->where('status', 'En attente')->sum('amount');
        $totalThisMonth = Payment::where('clinic_id', $clinicId)->where('status', 'Payé')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        return response()->json([
            'total_received' => $totalReceived,
            'total_pending' => $totalPending,
            'total_this_month' => $totalThisMonth,
        ]);
    }
}