<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use App\Models\core\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        
        $type = $request->query('type', 'daily'); // daily, monthly, yearly
        
        $queryAppts = Appointment::with('patient')->where('clinic_id', $clinicId)->where('status', Appointment::STATUS_COMPLETED);
        $queryExpenses = Expense::where('clinic_id', $clinicId);

        if ($type === 'daily') {
            $queryAppts->whereDate('appointment_date', now());
            $queryExpenses->whereDate('date', now());
        } elseif ($type === 'monthly') {
            $queryAppts->whereMonth('appointment_date', now()->month)->whereYear('appointment_date', now()->year);
            $queryExpenses->whereMonth('date', now()->month)->whereYear('date', now()->year);
        } elseif ($type === 'yearly') {
            $queryAppts->whereYear('appointment_date', now()->year);
            $queryExpenses->whereYear('date', now()->year);
        }

        $completedAppointments = $queryAppts->count();
        $totalExpenses = $queryExpenses->sum('amount');
        
        // Let's assume an appointment cost is 50 for simplicity if not defined
        // We can define it in settings later, but for now we'll mock revenue
        $totalRevenue = $completedAppointments * 100; // 100 EGP per consultation as dummy
        $netProfit = $totalRevenue - $totalExpenses;

        $appointments = $queryAppts->orderBy('appointment_date', 'desc')->get();
        $expenses = $queryExpenses->orderBy('date', 'desc')->get();

        return view('clinic.reports.index', compact(
            'completedAppointments', 'totalExpenses', 'totalRevenue', 'netProfit', 'type', 'appointments', 'expenses'
        ));
    }
}
