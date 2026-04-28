@extends('layouts.app')
@section('title', 'Consultation Details')
@section('content')

{{-- ═══════════════ PREMIUM PRINT AREA (HIDDEN) ═══════════════ --}}
<div id="RX_PRINT" style="display:none">
    <div style="font-family:'Inter', 'Segoe UI', sans-serif; max-width:800px; margin:0 auto; padding:40px; color:#1e293b; background:#fff; line-height:1.5;">
        
        {{-- Header --}}
        <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:4px solid #1f5d96; padding-bottom:20px; margin-bottom:25px;">
            <div style="display:flex; align-items:center; gap:15px;">
                <div style="width:60px; height:60px; background:linear-gradient(135deg,#1f5d96,#1ebfab); color:#fff; font-size:26px; font-weight:900; font-style:italic; border-radius:14px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);">Rx</div>
                <div>
                    <div style="font-size:24px; font-weight:800; color:#1f5d96; letter-spacing:-0.02em;">{{ App\Models\Setting::get('system_name','ClinicOne') }}</div>
                    <div style="font-size:12px; color:#64748b; font-weight:500; text-transform:uppercase; letter-spacing:0.05em;">Medical Center & Specialized Care</div>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:18px; font-weight:700; color:#0f172a;">Dr. {{ $consultation->doctor->name }}</div>
                <div style="font-size:13px; color:#64748b; font-weight:500; margin-top:2px;">Senior Specialist Physician</div>
                <div style="font-size:13px; color:#1f5d96; font-weight:600; margin-top:4px;">{{ $consultation->doctor->phone ?? '—' }}</div>
            </div>
        </div>

        {{-- Patient Info Bar --}}
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; display:grid; grid-template-columns:repeat(4, 1fr); margin-bottom:25px; overflow:hidden;">
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Patient Name</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $consultation->patient->full_name }}</div>
            </div>
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Age / Gender</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $consultation->patient->birth_date ? \Carbon\Carbon::parse($consultation->patient->birth_date)->age.' Years' : ($consultation->patient->age??'—') }} / {{ ucfirst($consultation->patient->gender??'—') }}</div>
            </div>
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Visit Date</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $consultation->created_at->format('d M Y') }}</div>
            </div>
            <div style="padding:12px 16px;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Record ID</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">#{{ str_pad($consultation->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        {{-- Vitals Section --}}
        @php
            $vitals = array_filter([
                'BP' => $consultation->bp,
                'Temp' => $consultation->temp ? $consultation->temp . ' °C' : null,
                'Pulse' => $consultation->pulse ? $consultation->pulse . ' bpm' : null,
                'HR' => $consultation->hr ? $consultation->hr . ' bpm' : null,
                'RR' => $consultation->rr ? $consultation->rr . ' /min' : null,
                'SpO2' => $consultation->spo2 ? $consultation->spo2 . ' %' : null,
                'Weight' => $consultation->weight ? $consultation->weight . ' kg' : null,
                'Height' => $consultation->height ? $consultation->height . ' cm' : null,
            ]);
        @endphp
        @if(count($vitals))
        <div style="margin-bottom:25px;">
            <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                <span style="font-size:16px;">⚕</span> Vital Signs
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:10px;">
                @foreach($vitals as $label => $val)
                <div style="background:#f1f5f9; border:1px solid #e2e8f0; border-radius:8px; padding:6px 12px; text-align:center; min-width:70px;">
                    <div style="font-size:9px; font-weight:700; color:#94a3b8; text-transform:uppercase;">{{ $label }}</div>
                    <div style="font-size:14px; font-weight:700; color:#1f5d96;">{{ $val }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Diagnosis & Symptoms Section --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px;">
            <div>
                <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px;">🔬</span> Clinical Diagnosis
                </div>
                <div style="font-size:14px; font-weight:700; color:#0f172a; background:#f1f5f9; padding:12px; border-radius:8px; border-left:4px solid #1f5d96;">{{ $consultation->diagnosis }}</div>
            </div>
            @if($consultation->symptoms)
            <div>
                <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px;">📋</span> Patient Complaints
                </div>
                <div style="font-size:13px; color:#475569; font-style:italic;">{{ $consultation->symptoms }}</div>
            </div>
            @endif
        </div>

        {{-- Prescription Section --}}
        <div style="margin-bottom:30px;">
            <div style="display:flex; align-items:baseline; gap:10px; border-bottom:2px solid #f1f5f9; padding-bottom:8px; margin-bottom:15px;">
                <span style="font-size:32px; font-weight:900; color:#1f5d96; font-style:italic;">℞</span>
                <span style="font-size:16px; font-weight:700; color:#1e293b; text-transform:uppercase; letter-spacing:0.05em;">Medication Plan</span>
            </div>
            
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:12px; text-align:left; font-size:11px; font-weight:700; color:#64748b; border-bottom:2px solid #e2e8f0;">#</th>
                        <th style="padding:12px; text-align:left; font-size:11px; font-weight:700; color:#64748b; border-bottom:2px solid #e2e8f0;">Medicine & Generic</th>
                        <th style="padding:12px; text-align:left; font-size:11px; font-weight:700; color:#64748b; border-bottom:2px solid #e2e8f0;">Dose & Frequency</th>
                        <th style="padding:12px; text-align:left; font-size:11px; font-weight:700; color:#64748b; border-bottom:2px solid #e2e8f0;">Route</th>
                        <th style="padding:12px; text-align:left; font-size:11px; font-weight:700; color:#64748b; border-bottom:2px solid #e2e8f0;">Duration</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultation->medicationRecords as $idx => $med)
                    <tr style="{{ $idx % 2 ? 'background:#f8fafc;' : '' }}">
                        <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#1f5d96;">{{ $idx + 1 }}</td>
                        <td style="padding:12px; border-bottom:1px solid #f1f5f9;">
                            <div style="font-weight:700; font-size:14px;">{{ $med->name }}</div>
                            @if($med->generic)<div style="font-size:11px; color:#94a3b8;">{{ $med->generic }}</div>@endif
                        </td>
                        <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">{{ $med->frequency ?: '—' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">{{ $med->route ?: '—' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">{{ $med->duration ?: '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="padding:30px; text-align:center; color:#94a3b8; font-style:italic;">No medications specified</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div style="margin-top:60px; display:flex; justify-content:space-between; align-items:flex-end;">
            <div style="text-align:center;">
                <div style="width:200px; border-bottom:1px solid #cbd5e1; margin-bottom:8px;"></div>
                <div style="font-size:11px; color:#94a3b8; font-weight:600; text-transform:uppercase;">Clinic Stamp & Doctor's Signature</div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:15px; font-weight:700; color:#1ebfab; margin-bottom:4px;">🌿 Wishing you a fast recovery</div>
                <div style="font-size:11px; color:#94a3b8;">{{ $consultation->created_at->format('Y-m-d H:i') }} | Generated by ClinicOne</div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════ MAIN VIEW ═══════════════ --}}
<div class="page-header d-print-none">
    <div>
        <h1 class="page-title">Consultation Report</h1>
        <p class="page-subtitle">Reviewing records for <strong>{{ $consultation->patient->full_name }}</strong></p>
    </div>
    <div class="page-header-actions">
        <button onclick="window.print()" class="btn btn-accent">
            <i class="ph-bold ph-printer"></i>
            <span>Print Prescription</span>
        </button>
        <a href="{{ route('clinic.patients.show', $consultation->patient_id) }}" class="btn btn-ghost">
            <i class="ph-bold ph-arrow-left"></i>
            <span>Patient File</span>
        </a>
    </div>
</div>

<div class="dashboard-grid d-print-none" style="grid-template-columns: 320px 1fr; gap: 24px;">
    
    {{-- Summary --}}
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Patient Profile</h3></div>
            <div class="card-body">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <div class="user-avatar-initials" style="width:52px; height:52px; font-size:18px; background:var(--clr-primary-500);">{{ mb_substr($consultation->patient->full_name,0,2) }}</div>
                    <div>
                        <div class="fw-800" style="font-size:16px;">{{ $consultation->patient->full_name }}</div>
                        <div class="text-muted text-sm">{{ $consultation->patient->english_name }}</div>
                    </div>
                </div>
                <div class="text-sm mb-12 d-flex justify-between">
                    <span class="text-muted">Gender:</span> 
                    <span class="fw-600">{{ ucfirst($consultation->patient->gender) }}</span>
                </div>
                <div class="text-sm mb-12 d-flex justify-between">
                    <span class="text-muted">Age:</span> 
                    <span class="fw-600">{{ $consultation->patient->birth_date ? \Carbon\Carbon::parse($consultation->patient->birth_date)->age . ' Yrs' : ($consultation->patient->age ?: '—') }}</span>
                </div>
                <div class="text-sm mb-12 d-flex justify-between">
                    <span class="text-muted">Blood Group:</span> 
                    <span class="badge badge-primary">{{ $consultation->patient->blood_group ?: '—' }}</span>
                </div>
            </div>
        </div>

        @if(count($vitals))
        <div class="card">
            <div class="card-header"><h3 class="card-title">Vital Signs</h3></div>
            <div class="card-body" style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                @foreach($vitals as $label => $val)
                <div style="background:var(--clr-n-50); padding:10px; border-radius:8px; text-align:center;">
                    <div style="font-size:10px; font-weight:700; color:var(--clr-n-500); text-transform:uppercase;">{{ $label }}</div>
                    <div class="fw-700" style="font-size:15px; color:var(--clr-primary-600);">{{ $val }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Details --}}
    <div style="display:flex; flex-direction:column; gap:24px;">
        
        {{-- Diagnosis & Symptoms --}}
        <div class="card">
            <div class="card-body">
                <div class="mb-24">
                    <h3 class="fw-800 mb-12" style="color:var(--clr-primary-600); border-bottom:1px solid var(--clr-n-100); padding-bottom:10px;">Clinical Diagnosis</h3>
                    <div class="text-lg fw-700" style="background:var(--clr-primary-50); color:var(--clr-primary-800); padding:15px; border-radius:10px; border-left:5px solid var(--clr-primary-500);">
                        {{ $consultation->diagnosis }}
                    </div>
                </div>

                @if($consultation->symptoms)
                <div>
                    <h3 class="fw-800 mb-8" style="color:var(--clr-n-700);">Symptoms & Complaints</h3>
                    <div class="text-muted" style="line-height:1.7; white-space:pre-wrap;">{{ $consultation->symptoms }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Medications --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title">Medication Plan</h3></div>
            <div class="card-body" style="padding:0;">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>Medicine</th>
                            <th>Dose / Frequency</th>
                            <th>Route</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultation->medicationRecords as $idx => $med)
                        <tr>
                            <td class="fw-700 text-muted">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-700">{{ $med->name }}</div>
                                @if($med->generic)<div class="text-xs text-muted">{{ $med->generic }}</div>@endif
                            </td>
                            <td>{{ $med->frequency ?: '—' }}</td>
                            <td>{{ $med->route ?: '—' }}</td>
                            <td>{{ $med->duration ?: '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted" style="padding:30px;">No medications found in this record.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($consultation->notes)
        <div class="card" style="border-left:5px solid var(--clr-danger-500);">
            <div class="card-header"><h3 class="card-title text-danger">Private Internal Notes</h3></div>
            <div class="card-body">
                <div class="text-danger" style="line-height:1.7; white-space:pre-wrap;">{{ $consultation->notes }}</div>
                <div class="text-xs text-muted mt-12 italic">* This section is private and will not appear on the printed prescription.</div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
@media print {
    body > *:not(#RX_PRINT) { display: none !important; }
    #RX_PRINT { display: block !important; }
}
</style>
@endsection
