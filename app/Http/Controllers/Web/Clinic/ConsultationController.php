<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use App\Models\core\Consultation;
use App\Models\core\ConsultationMedication;
use App\Models\core\Diagnosis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function create(Appointment $appointment): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        abort_if($appointment->clinic_id !== $clinicId, 403);

        $patient = $appointment->patient;
        $diagnoses = Diagnosis::where('clinic_id', $clinicId)->orderBy('name')->get();

        return view('clinic.consultations.create', compact('appointment', 'patient', 'diagnoses'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        abort_if($appointment->clinic_id !== $clinicId, 403);

        $validated = $request->validate([
            'symptoms'    => 'nullable|string',
            'diagnosis'   => 'required|string',
            'treatment'   => 'nullable|string',
            'notes'       => 'nullable|string',
            'bp'          => 'nullable|string|max:20',
            'temp'        => 'nullable|string|max:10',
            'pulse'       => 'nullable|string|max:10',
            'hr'          => 'nullable|string|max:10',
            'rr'          => 'nullable|string|max:10',
            'spo2'        => 'nullable|string|max:10',
            'weight'      => 'nullable|string|max:10',
            'height'      => 'nullable|string|max:10',
            'medications' => 'nullable|array',
            'medications.*.name'      => 'nullable|string',
            'medications.*.generic'   => 'nullable|string',
            'medications.*.frequency' => 'nullable|string',
            'medications.*.route'     => 'nullable|string',
            'medications.*.duration'  => 'nullable|string',
        ]);

        $consultation = Consultation::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => $appointment->doctor_id,
            'clinic_id'      => $appointment->clinic_id,
            'symptoms'       => $validated['symptoms'] ?? null,
            'diagnosis'      => $validated['diagnosis'],
            'treatment'      => $validated['treatment'] ?? null,
            'notes'          => $validated['notes'] ?? null,
            'bp'             => $validated['bp'] ?? null,
            'temp'           => $validated['temp'] ?? null,
            'pulse'          => $validated['pulse'] ?? null,
            'hr'             => $validated['hr'] ?? null,
            'rr'             => $validated['rr'] ?? null,
            'spo2'           => $validated['spo2'] ?? null,
            'weight'         => $validated['weight'] ?? null,
            'height'         => $validated['height'] ?? null,
        ]);

        // Save medications to dedicated table
        foreach (($validated['medications'] ?? []) as $idx => $med) {
            if (empty($med['name'])) {
                continue;
            }

            ConsultationMedication::create([
                'consultation_id' => $consultation->id,
                'name'            => $med['name'],
                'generic'         => $med['generic'] ?? null,
                'frequency'       => $med['frequency'] ?? null,
                'route'           => $med['route'] ?? null,
                'duration'        => $med['duration'] ?? null,
                'sort_order'      => $idx,
            ]);
        }

        $appointment->update(['status' => Appointment::STATUS_COMPLETED]);

        return redirect()->route('clinic.consultations.show', $consultation->id)
            ->with('success', 'Consultation saved successfully.');
    }

    public function show(Consultation $consultation): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        abort_if($consultation->clinic_id !== $clinicId, 403);

        return view('clinic.consultations.show', compact('consultation'));
    }

    /** Store a new diagnosis in real-time (AJAX) */
    public function storeDiagnosis(Request $request)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');

        $request->validate(['name' => 'required|string|max:255']);

        $diagnosis = Diagnosis::firstOrCreate(
            ['clinic_id' => $clinicId, 'name' => trim($request->name)]
        );

        return response()->json(['id' => $diagnosis->id, 'name' => $diagnosis->name]);
    }
}
