<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DentalPlan;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\WaitingRoom;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $clinicId = auth()->user()->clinic_id;
        $today = now()->format('Y-m-d');
        $thisMonth = now()->format('Y-m');

        // Stats for today
        $todayAppointments = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', now()->toDateString())->count();
        $todayConfirmed = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', now()->toDateString())->where('status', 'Confirmé')->count();
        $todayEnAttente = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', now()->toDateString())->where('status', 'En attente')->count();
        $todayEnConsultation = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', now()->toDateString())->where('status', 'En consultation')->count();
        $todayTermine = Appointment::where('clinic_id', $clinicId)->whereDate('appointment_date', now()->toDateString())->where('status', 'Terminé')->count();

        // Stats for this month
        $monthRevenue = Payment::where('clinic_id', $clinicId)->where('status', 'Payé')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $monthPaymentsRemaining = Patient::where('clinic_id', $clinicId)->sum('balance');

        // General stats
        $totalPatients = Patient::where('clinic_id', $clinicId)->count();
        $newPatientsThisMonth = Patient::where('clinic_id', $clinicId)->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $patientsEnTraitement = Patient::where('clinic_id', $clinicId)->where('status', 'En traitement')->count();
        $activePlans = DentalPlan::where('clinic_id', $clinicId)->where('status', 'Actif')->count();
        $completedPlans = DentalPlan::where('clinic_id', $clinicId)->where('status', 'Terminé')->count();

        // Waiting room stats
        $waitingEnAttente = WaitingRoom::where('clinic_id', $clinicId)->where('status', 'En attente')->count();
        $waitingEnConsultation = WaitingRoom::where('clinic_id', $clinicId)->where('status', 'En consultation')->count();
        $waitingProchain = WaitingRoom::where('clinic_id', $clinicId)->where('status', 'Prochain')->count();
        $waitingTermine = WaitingRoom::where('clinic_id', $clinicId)->where('status', 'Terminé')->count();

        // Revenue chart data (last 6 months)
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenue = Payment::where('clinic_id', $clinicId)->where('status', 'Payé')
                ->whereMonth('payment_date', $month->month)
                ->whereYear('payment_date', $month->year)
                ->sum('amount');
            $revenueChart[] = [
                'label' => $month->format('M'),
                'value' => $revenue,
            ];
        }

        // Appointment status breakdown
        $appointmentStats = [
            ['label' => 'Confirmés', 'value' => Appointment::where('clinic_id', $clinicId)->where('status', 'Confirmé')->count(), 'color' => 'bg-[#22C55E]'],
            ['label' => 'En attente', 'value' => Appointment::where('clinic_id', $clinicId)->where('status', 'En attente')->count(), 'color' => 'bg-[#F59E0B]'],
            ['label' => 'Annulés', 'value' => Appointment::where('clinic_id', $clinicId)->where('status', 'Annulé')->count(), 'color' => 'bg-[#EF4444]'],
            ['label' => 'Terminés', 'value' => Appointment::where('clinic_id', $clinicId)->where('status', 'Terminé')->count(), 'color' => 'bg-[#2563EB]'],
        ];

        // Treatment breakdown
        $treatmentBreakdown = Treatment::where('clinic_id', $clinicId)->select('name')
            ->selectRaw('count(*) as count')
            ->groupBy('name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item, $index) {
                $colors = ['bg-[#0F766E]', 'bg-[#2563EB]', 'bg-[#F59E0B]', 'bg-[#7C3AED]', 'bg-[#06B6D4]'];
                return [
                    'name' => $item->name,
                    'count' => $item->count,
                    'color' => $colors[$index] ?? 'bg-[#0F766E]',
                ];
            });

        // Dentist performance
        $dentistPerformance = \App\Models\User::where('role', 'dentist')
            ->where('clinic_id', $clinicId)
            ->withCount('appointments as patients_count')
            ->get()
            ->map(function ($dentist) use ($clinicId) {
                $revenue = \App\Models\Payment::where('clinic_id', $clinicId)->where('status', 'Payé')
                    ->whereHas('appointment', function ($q) use ($dentist) {
                        $q->where('dentist_id', $dentist->id);
                    })
                    ->sum('amount');

                $totalAppointments = Appointment::where('clinic_id', $clinicId)
                    ->where('dentist_id', $dentist->id)
                    ->count();
                $completedAppointments = Appointment::where('clinic_id', $clinicId)
                    ->where('dentist_id', $dentist->id)
                    ->where('status', 'Terminé')
                    ->count();
                $attendanceRate = $totalAppointments > 0
                    ? round(($completedAppointments / $totalAppointments) * 100)
                    : 0;
                $score = $totalAppointments > 0
                    ? min(100, round(($completedAppointments / $totalAppointments) * 100 + ($revenue / max(1, $totalAppointments)) / 1000))
                    : 0;

                return [
                    'name' => $dentist->name,
                    'role' => $dentist->specialty,
                    'patients' => $dentist->patients_count,
                    'revenue' => number_format($revenue, 0, ',', ' ') . ' DA',
                    'rate' => $attendanceRate . '%',
                    'score' => min(100, $score),
                ];
            });

        // Recent activity
        $recentPayments = Payment::with(['patient'])
            ->where('clinic_id', $clinicId)
            ->where('status', 'Payé')
            ->latest('payment_date')
            ->limit(5)
            ->get()
            ->map(function ($payment) {
                return [
                    'time' => $payment->payment_date->format('H:i'),
                    'title' => 'Paiements',
                    'detail' => "Encaissement {$payment->method} de " . number_format($payment->amount, 0, ',', ' ') . ' DA',
                    'icon' => 'CreditCard',
                    'color' => 'text-[#0F766E]',
                    'bg' => 'bg-teal-50',
                ];
            });

        $recentAppointments = Appointment::with(['patient'])
            ->where('clinic_id', $clinicId)
            ->where('status', 'Confirmé')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function ($appointment) {
                return [
                    'time' => $appointment->created_at->format('H:i'),
                    'title' => 'Rendez-vous',
                    'detail' => "Nouveau RDV pour {$appointment->patient->first_name} {$appointment->patient->last_name}",
                    'icon' => 'CalendarDays',
                    'color' => 'text-[#2563EB]',
                    'bg' => 'bg-blue-50',
                ];
            });

        $recentActivity = $recentPayments->merge($recentAppointments)
            ->sortByDesc('time')
            ->values()
            ->take(5);

        return response()->json([
            'stats' => [
                'today_appointments' => $todayAppointments,
                'today_confirmed' => $todayConfirmed,
                'today_en_attente' => $todayEnAttente,
                'today_en_consultation' => $todayEnConsultation,
                'today_termine' => $todayTermine,
                'month_revenue' => $monthRevenue,
                'month_payments_remaining' => $monthPaymentsRemaining,
                'total_patients' => $totalPatients,
                'new_patients_this_month' => $newPatientsThisMonth,
                'patients_en_traitement' => $patientsEnTraitement,
                'active_plans' => $activePlans,
                'completed_plans' => $completedPlans,
            ],
            'waiting_room' => [
                'en_attente' => $waitingEnAttente,
                'en_consultation' => $waitingEnConsultation,
                'prochain' => $waitingProchain,
                'termine' => $waitingTermine,
            ],
            'revenue_chart' => $revenueChart,
            'appointment_stats' => $appointmentStats,
            'treatment_breakdown' => $treatmentBreakdown,
            'dentist_performance' => $dentistPerformance,
            'recent_activity' => $recentActivity,
        ]);
    }
}