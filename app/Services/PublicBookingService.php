<?php

namespace App\Services;

use App\Models\core\Appointment;
use App\Models\core\Patient;
use Illuminate\Support\Facades\DB;

class PublicBookingService
{
    public function __construct(
        protected AppointmentService $appointmentService
    ) {}

    /**
     * Book an appointment publicly. Match or create a patient based on clinic_id and phone.
     */
    public function book(array $data): Appointment
    {
        return DB::transaction(function () use ($data) {
            // Find patient by phone and clinic_id, or create a new one
            $patient = Patient::firstOrCreate(
                [
                    'phone' => $data['phone'],
                    'clinic_id' => $data['clinic_id'],
                ],
                [
                    'full_name' => $data['full_name'],
                    'english_name' => $data['english_name'] ?? $data['full_name'], // fallback to full_name if not provided
                    'gender' => $data['gender'] ?? null,
                    'birth_date' => $data['birth_date'] ?? null,
                ]
            );

            // Now that we have a patient_id, pass it to the AppointmentService to book
            $bookingData = [
                'doctor_id' => $data['doctor_id'],
                'patient_id' => $patient->id,
                'appointment_date' => $data['appointment_date'],
                'start_time' => $data['start_time'],
                'source' => 'online',
                'notes' => $data['notes'] ?? null,
            ];

            return $this->appointmentService->book($bookingData, $data['clinic_id']);
        });
    }
}
