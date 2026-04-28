<?php

namespace App\Http\Controllers\Api\v1\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use App\Traits\HttpResponses;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class QueueController extends Controller
{
    use HttpResponses;

    /**
     * Get the current queue state for a specific doctor today.
     */
    public function show(int $doctorId): JsonResponse
    {
        $today = Carbon::today()->format('Y-m-d');
        
        $clinicId = resolveClinicId(request());

        $currentAppointment = Appointment::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('appointment_date', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->orderBy('queue_number', 'asc')
            ->orderBy('start_time', 'asc')
            ->with('patient')
            ->first();

        $remainingCount = Appointment::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('appointment_date', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->count();

        return $this->success([
            'current_appointment' => $currentAppointment,
            'remaining_count' => $remainingCount,
        ]);
    }

    /**
     * Advance the queue (complete the current appointment and get the next one).
     */
    public function advance(int $doctorId): JsonResponse
    {
        $today = Carbon::today()->format('Y-m-d');
        $clinicId = resolveClinicId(request());

        $currentAppointment = Appointment::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('appointment_date', $today)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->orderBy('queue_number', 'asc')
            ->orderBy('start_time', 'asc')
            ->first();

        if ($currentAppointment) {
            $currentAppointment->update(['status' => Appointment::STATUS_COMPLETED]);
        }

        return $this->show($doctorId);
    }
}
