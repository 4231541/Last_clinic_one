<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use App\Models\core\Appointment;
use App\Models\core\Patient;
use App\Models\core\Doctor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        
        $query = Appointment::with(['patient', 'doctor'])
            ->where('clinic_id', $clinicId);

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $appointments = $query->latest()
            ->paginate(15);
            
        return view('clinic.appointments.index', compact('appointments'));
    }

    public function confirm(Appointment $appointment)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        abort_if($appointment->clinic_id !== $clinicId, 403);

        if ($appointment->status === Appointment::STATUS_PENDING) {
            // Assign queue number (last queue of that day + 1)
            $lastQueue = Appointment::where('clinic_id', $clinicId)
                ->whereDate('appointment_date', $appointment->appointment_date)
                ->max('queue_number');
                
            $appointment->update([
                'status' => Appointment::STATUS_CONFIRMED,
                'queue_number' => $lastQueue ? $lastQueue + 1 : 1
            ]);

            return back()->with('success', 'Appointment confirmed and added to queue.');
        }

        return back()->with('error', 'Appointment cannot be confirmed.');
    }

    public function create(): View
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        
        $patients = Patient::where('clinic_id', $clinicId)->get();
        // Get all doctors in this clinic
        $doctors = Doctor::whereHas('clinics', function($q) use ($clinicId) {
            $q->where('clinics.id', $clinicId);
        })->get();
        
        return view('clinic.appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $clinicId = auth()->user()->doctor->clinics()->value('clinics.id');
        
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'source' => 'required|in:clinic,online',
            'is_paid' => 'boolean',
            'notes' => 'nullable|string',
        ]);
        
        // Calculate end_time based on schedule or default 30 mins
        $validated['end_time'] = \Carbon\Carbon::parse($validated['start_time'])->addMinutes(30)->format('H:i');
        $validated['clinic_id'] = $clinicId;
        $validated['status'] = Appointment::STATUS_CONFIRMED; // Confirm directly since it's from clinic
        
        // Ensure boolean casting for is_paid from checkbox
        $validated['is_paid'] = $request->has('is_paid');

        // Assign queue number (last queue of that day + 1)
        $lastQueue = Appointment::where('clinic_id', $clinicId)
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->max('queue_number');
            
        $validated['queue_number'] = $lastQueue ? $lastQueue + 1 : 1;

        Appointment::create($validated);

        return redirect()->route('clinic.appointments.index')->with('success', 'Appointment booked successfully.');
    }
}
