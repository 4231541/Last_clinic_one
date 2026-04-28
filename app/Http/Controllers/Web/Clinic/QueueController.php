<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function show(): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        return view('clinic.queue.show', compact('clinicId'));
    }

    public function data(Request $request)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');

        $currentPatient = Appointment::with('patient')
            ->where('clinic_id', $clinicId)
            ->whereDate('appointment_date', now())
            ->where('status', Appointment::STATUS_CONFIRMED)
            ->orderBy('queue_number', 'asc')
            ->first();

        $nextPatients = Appointment::with('patient')
            ->where('clinic_id', $clinicId)
            ->whereDate('appointment_date', now())
            ->where('status', Appointment::STATUS_CONFIRMED)
            ->where('id', '!=', $currentPatient?->id ?? 0)
            ->orderBy('queue_number', 'asc')
            ->limit(5)
            ->get();

        return response()->json([
            'current' => $currentPatient ? [
                'id' => $currentPatient->id,
                'name' => $currentPatient->patient->full_name,
                'queue_number' => $currentPatient->queue_number,
            ] : null,
            'next' => $nextPatients->map(fn ($app) => [
                'id' => $app->id,
                'name' => $app->patient->full_name,
                'queue_number' => $app->queue_number,
            ])
        ]);
    }
}
