<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Check for new online appointments that are pending.
     */
    public function check(): JsonResponse
    {
        $user = auth()->user();
        $query = Appointment::with(['patient', 'clinic'])
            ->where('source', 'online')
            ->where('status', Appointment::STATUS_PENDING);

        // If it's a doctor, only show their clinic's appointments
        if ($user->role === 'doctor' && $user->doctor) {
            $clinicId = $user->doctor->clinics()->value('clinics.id');
            $query->where('clinic_id', $clinicId);
        } elseif ($user->role === 'admin') {
            // Super Admin sees all pending online bookings
        } else {
            // Other roles (e.g. patients) see nothing
            return response()->json(['count' => 0, 'appointments' => []]);
        }
        
        $count = $query->count();
        $appointments = $query->latest()
            ->take(5)
            ->get()
            ->map(function($app) {
                return [
                    'id' => $app->id,
                    'patient_name' => $app->patient?->full_name ?? 'مريض غير معروف',
                    'clinic_name' => $app->clinic?->name ?? 'عيادة',
                    'time' => \Carbon\Carbon::parse($app->start_time)->format('h:i A'),
                    'date' => $app->appointment_date ? $app->appointment_date->format('Y-m-d') : '-',
                ];
            });

        return response()->json([
            'count' => $count,
            'appointments' => $appointments
        ]);
    }
}
