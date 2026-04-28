@extends('layouts.app')
@section('title','New Consultation')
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
                <div style="font-size:18px; font-weight:700; color:#0f172a;">Dr. {{ auth()->user()->name }}</div>
                <div style="font-size:13px; color:#64748b; font-weight:500; margin-top:2px;">Senior Specialist Physician</div>
                <div style="font-size:13px; color:#1f5d96; font-weight:600; margin-top:4px;" id="rx_doctor_phone">{{ auth()->user()->phone ?? '—' }}</div>
            </div>
        </div>

        {{-- Patient Info Bar --}}
        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; display:grid; grid-template-columns:repeat(4, 1fr); margin-bottom:25px; overflow:hidden;">
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Patient Name</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $patient->full_name }}</div>
            </div>
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Age / Gender</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ $patient->birth_date ? \Carbon\Carbon::parse($patient->birth_date)->age.' Years' : ($patient->age??'—') }} / {{ ucfirst($patient->gender??'—') }}</div>
            </div>
            <div style="padding:12px 16px; border-right:1px solid #e2e8f0;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Visit Date</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">{{ now()->format('d M Y') }}</div>
            </div>
            <div style="padding:12px 16px;">
                <div style="font-size:10px; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:4px;">Record ID</div>
                <div style="font-size:14px; font-weight:700; color:#1e293b;">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        {{-- Vitals Section --}}
        <div id="rx_vitals_section" style="display:none; margin-bottom:25px;">
            <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                <span style="font-size:16px;">⚕</span> Vital Signs
            </div>
            <div id="rx_vitals_grid" style="display:flex; flex-wrap:wrap; gap:10px;"></div>
        </div>

        {{-- Diagnosis & Symptoms Section --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px;">
            <div>
                <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px;">🔬</span> Clinical Diagnosis
                </div>
                <div id="rx_diagnosis" style="font-size:14px; font-weight:700; color:#0f172a; background:#f1f5f9; padding:12px; border-radius:8px; border-left:4px solid #1f5d96;">—</div>
            </div>
            <div id="rx_symptoms_section" style="display:none;">
                <div style="font-size:11px; font-weight:800; color:#1f5d96; text-transform:uppercase; letter-spacing:0.1em; border-bottom:1px solid #e2e8f0; padding-bottom:6px; margin-bottom:12px; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:16px;">📋</span> Patient Complaints
                </div>
                <div id="rx_symptoms" style="font-size:13px; color:#475569; font-style:italic;"></div>
            </div>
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
                <tbody id="rx_meds_body">
                    <tr><td colspan="5" style="padding:30px; text-align:center; color:#94a3b8; font-style:italic;">No medications specified</td></tr>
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
                <div style="font-size:11px; color:#94a3b8;">{{ now()->format('Y-m-d H:i') }} | Generated by ClinicOne</div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════ MAIN VIEW ═══════════════ --}}
<div class="page-header">
  <div>
    <h1 class="page-title">New Consultation</h1>
    <p class="page-subtitle">Patient: <strong>{{ $patient->full_name }}</strong></p>
  </div>
  <div class="page-header-actions">
    <button type="button" onclick="handlePrint()" class="btn btn-accent" id="btn-print" style="display:none;">
      <i class="ph-bold ph-printer"></i> <span>Print Prescription</span>
    </button>
    <a href="{{ route('clinic.queue.show') }}" class="btn btn-ghost">
      <i class="ph-bold ph-arrow-left"></i> <span>Back to Queue</span>
    </a>
  </div>
</div>

<form method="POST" action="{{ route('clinic.consultations.store', $appointment->id) }}" id="form-consultation">
    @csrf
    <div style="display:grid; grid-template-columns:300px 1fr; gap:24px; align-items:start;">
        
        {{-- Side Info --}}
        <div style="display:flex; flex-direction:column; gap:20px;">
            {{-- Patient Summary --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Patient Profile</h3></div>
                <div class="card-body">
                    <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                        <div class="user-avatar-initials" style="width:48px; height:48px; font-size:16px; background:var(--clr-primary-500);">{{ mb_substr($patient->full_name,0,2) }}</div>
                        <div>
                            <div class="fw-700" style="font-size:15px;">{{ $patient->full_name }}</div>
                            <div class="text-muted text-sm">{{ $patient->english_name }}</div>
                        </div>
                    </div>
                    <div class="text-sm mb-8"><span class="text-muted">Age:</span> {{ $patient->birth_date ? \Carbon\Carbon::parse($patient->birth_date)->age.' yrs' : ($patient->age??'—') }}</div>
                    <div class="text-sm mb-8"><span class="text-muted">Gender:</span> {{ ucfirst($patient->gender) }}</div>
                    <div class="text-sm mb-8"><span class="text-muted">Phone:</span> <span dir="ltr">{{ $patient->phone }}</span></div>
                    <div class="text-sm mb-8"><span class="text-muted">Blood:</span> <span class="badge badge-primary">{{ $patient->blood_group ?? '—' }}</span></div>
                    @if($patient->medical_history)
                        <div style="margin-top:15px; padding-top:15px; border-top:1px solid var(--clr-n-100);">
                            <div class="text-xs text-muted fw-700 mb-4 uppercase">Medical History</div>
                            <div class="text-sm" style="line-height:1.6;">{{ $patient->medical_history }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Vital Signs Card --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Vital Signs</h3></div>
                <div class="card-body" style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    @foreach([
                        ['bp','BP','mmHg','120/80'],
                        ['temp','Temp','°C','37.0'],
                        ['pulse','Pulse','bpm','72'],
                        ['hr','HR','bpm','75'],
                        ['rr','RR','/min','16'],
                        ['spo2','SpO2','%','98'],
                        ['weight','Weight','kg','70'],
                        ['height','Height','cm','170']
                    ] as [$id, $label, $unit, $placeholder])
                        <div>
                            <label style="font-size:10px; font-weight:700; color:var(--clr-n-500); text-transform:uppercase; margin-bottom:4px; display:block;">{{ $label }} <span style="font-weight:400;">({{ $unit }})</span></label>
                            <input type="text" name="{{ $id }}" id="v_{{ $id }}" class="form-control text-center fw-600" style="padding:6px 4px; font-size:13px;" placeholder="{{ $placeholder }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Main Form Content --}}
        <div style="display:flex; flex-direction:column; gap:20px;">
            
            {{-- Symptoms --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Clinical Notes / Symptoms</h3></div>
                <div class="card-body">
                    <textarea name="symptoms" id="field_symptoms" class="form-control" rows="3" placeholder="Describe symptoms, duration, and patient complaints..."></textarea>
                </div>
            </div>

            {{-- Diagnosis --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Diagnosis</h3>
                    <span class="badge badge-neutral text-xs">Dynamic Search & Store</span>
                </div>
                <div class="card-body">
                    <div id="box-dx-tags" style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px;"></div>
                    <input type="hidden" name="diagnosis" id="field_dx_hidden" required>
                    <div style="position:relative;">
                        <input type="text" id="input_dx" class="form-control" placeholder="Search or type to add new diagnosis..." autocomplete="off">
                        <div id="drop_dx" style="display:none; position:absolute; top:calc(100% + 5px); left:0; right:0; background:white; border:1px solid #cbd5e1; border-radius:10px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1); z-index:100; max-height:220px; overflow-y:auto;"></div>
                    </div>
                    <div class="form-hint mt-8">Press Enter or click "+ Add" to save a new diagnosis immediately.</div>
                </div>
            </div>

            {{-- Medications Table --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Medication Plan (Prescription)</h3>
                    <button type="button" class="btn btn-sm btn-accent" onclick="addNewMedRow()">
                        <i class="ph-bold ph-plus"></i> <span>Add Drug</span>
                    </button>
                </div>
                <div style="overflow-x:auto;">
                    <table class="table" id="table_meds" style="margin-bottom:0;">
                        <thead>
                            <tr>
                                <th style="width:40px;">#</th>
                                <th>Medicine Name *</th>
                                <th>Generic Name</th>
                                <th>Frequency / Dose</th>
                                <th>Route (طريقة الإعطاء)</th>
                                <th>Duration</th>
                                <th style="width:40px;"></th>
                            </tr>
                        </thead>
                        <tbody id="meds_tbody">
                            <tr id="meds_empty_state">
                                <td colspan="7" style="text-align:center; padding:40px; color:var(--clr-n-400);">
                                    <i class="ph-fill ph-pill" style="font-size:32px; display:block; margin-bottom:10px;"></i>
                                    No medications added yet. Click "+ Add Drug" above.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Private Notes --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Private Internal Notes</h3></div>
                <div class="card-body">
                    <textarea name="notes" class="form-control" rows="2" placeholder="Private notes for medical staff (won't be printed)..."></textarea>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="ph-bold ph-check-circle"></i>
                    <span>Complete Consultation</span>
                </button>
            </div>
        </div>
    </div>
</form>

<style>
.tag-dx { display:inline-flex; align-items:center; gap:6px; background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; border-radius:20px; padding:4px 14px; font-size:12px; font-weight:700; }
.tag-dx button { background:none; border:none; color:#60a5fa; cursor:pointer; font-size:16px; padding:0; margin-left:4px; line-height:1; }
.tag-dx button:hover { color:#ef4444; }

.dx-item { padding:10px 15px; cursor:pointer; font-size:13px; border-bottom:1px solid #f1f5f9; transition:all 0.2s; }
.dx-item:hover { background:#f8fafc; color:#1f5d96; }
.dx-item-add { color:#1ebfab; font-weight:700; background:#f0fdfa; }

.med-row-active td { vertical-align: middle; }

@media print {
    body > *:not(#RX_PRINT) { display: none !important; }
    #RX_PRINT { display: block !important; }
}
</style>

<script>
// --- Diagnosis System ---
let selectedDx = [];
const availDx = @json($diagnoses->map(fn($d) => ['id' => $d->id, 'name' => $d->name]));

function renderDxTags() {
    const container = document.getElementById('box-dx-tags');
    container.innerHTML = selectedDx.map((d, index) => `
        <div class="tag-dx">
            <i class="ph-bold ph-stethoscope"></i>
            <span>${d.name}</span>
            <button type="button" onclick="removeDx(${index})">×</button>
        </div>
    `).join('');
    document.getElementById('field_dx_hidden').value = selectedDx.map(d => d.name).join('; ');
    checkPrintButton();
}

function removeDx(index) {
    selectedDx.splice(index, 1);
    renderDxTags();
}

function addDx(name, id = null) {
    if (!name.trim()) return;
    if (selectedDx.some(d => d.name.toLowerCase() === name.toLowerCase())) return;
    selectedDx.push({ id, name: name.trim() });
    renderDxTags();
    document.getElementById('input_dx').value = '';
    document.getElementById('drop_dx').style.display = 'none';
}

function ajaxSaveDx(name) {
    fetch("{{ route('clinic.consultations.diagnoses.store') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: JSON.stringify({ name })
    })
    .then(r => r.json())
    .then(d => {
        availDx.push({ id: d.id, name: d.name });
        addDx(d.name, d.id);
    });
}

const dxInput = document.getElementById('input_dx');
const dxDrop = document.getElementById('drop_dx');

dxInput.addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();
    if (!q) { dxDrop.style.display = 'none'; return; }

    const matches = availDx.filter(d => d.name.toLowerCase().includes(q));
    const exact = availDx.some(d => d.name.toLowerCase() === q);

    let html = matches.map(d => `<div class="dx-item" onclick="addDx('${d.name.replace(/'/g,"\\'")}', ${d.id})">${d.name}</div>`).join('');
    if (!exact) {
        html += `<div class="dx-item dx-item-add" onclick="ajaxSaveDx('${this.value.trim().replace(/'/g,"\\'")}')">
            <i class="ph-bold ph-plus-circle"></i> + Add new: "<b>${this.value.trim()}</b>"
        </div>`;
    }
    dxDrop.innerHTML = html || '<div class="dx-item text-muted">No matches found</div>';
    dxDrop.style.display = 'block';
});

dxInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
        e.preventDefault();
        const q = dxInput.value.trim();
        if (!q) return;
        const exist = availDx.find(d => d.name.toLowerCase() === q.toLowerCase());
        if (exist) addDx(exist.name, exist.id);
        else ajaxSaveDx(q);
    }
});

document.addEventListener('click', (e) => {
    if (!e.target.closest('#input_dx') && !e.target.closest('#drop_dx')) dxDrop.style.display = 'none';
});

// --- Medication System ---
let medCounter = 0;
const FREQ = ['Once Daily', 'Twice Daily', 'Three times Daily', 'Four times Daily', 'Every 8 Hours', 'Every 12 Hours', 'Before Bedtime', 'As Needed (PRN)', 'Once Weekly'];
const ROUTE = ['فم (Oral)', 'حقن (Injection)', 'حقن وريدي (IV)', 'حقن عضلي (IM)', 'استنشاق (Inhale)', 'موضعي (Topical)', 'قطرة (Drops)', 'تحت اللسان'];
const DUR = ['3 Days', '5 Days', '7 Days', '10 Days', '14 Days', '1 Month', '3 Months', 'Ongoing'];

function addNewMedRow() {
    document.getElementById('meds_empty_state').style.display = 'none';
    const tbody = document.getElementById('meds_tbody');
    const index = medCounter++;
    const tr = document.createElement('tr');
    tr.id = `med-row-${index}`;
    tr.className = 'med-row-active';
    
    tr.innerHTML = `
        <td class="fw-700 text-muted">${tbody.querySelectorAll('tr.med-row-active').length + 1}</td>
        <td><input type="text" name="medications[${index}][name]" class="form-control" placeholder="e.g. Amoxicillin" required></td>
        <td><input type="text" name="medications[${index}][generic]" class="form-control" placeholder="Generic name"></td>
        <td>
            <select name="medications[${index}][frequency]" class="form-control">
                <option value="">— Select —</option>
                ${FREQ.map(f => `<option value="${f}">${f}</option>`).join('')}
            </select>
        </td>
        <td>
            <select name="medications[${index}][route]" class="form-control">
                <option value="">— اختر —</option>
                ${ROUTE.map(r => `<option value="${r}">${r}</option>`).join('')}
            </select>
        </td>
        <td>
            <select name="medications[${index}][duration]" class="form-control">
                <option value="">— Select —</option>
                ${DUR.map(d => `<option value="${d}">${d}</option>`).join('')}
            </select>
        </td>
        <td>
            <button type="button" class="btn-action delete" onclick="removeMedRow(${index})">
                <i class="ph-bold ph-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    checkPrintButton();
}

function removeMedRow(index) {
    const row = document.getElementById(`med-row-${index}`);
    if (row) row.remove();
    if (document.querySelectorAll('tr.med-row-active').length === 0) {
        document.getElementById('meds_empty_state').style.display = 'table-row';
    }
    checkPrintButton();
}

function checkPrintButton() {
    const hasDx = selectedDx.length > 0;
    const hasMeds = document.querySelectorAll('tr.med-row-active').length > 0;
    document.getElementById('btn-print').style.display = (hasDx || hasMeds) ? 'inline-flex' : 'none';
}

// --- Print Handler ---
function handlePrint() {
    // Vitals Logic
    const vitals = [
        ['bp','BP','mmHg'], ['temp','Temp','°C'], ['pulse','Pulse','bpm'], ['hr','HR','bpm'],
        ['rr','RR','/min'], ['spo2','SpO2','%'], ['weight','Weight','kg'], ['height','Height','cm']
    ];
    let vitalsHtml = '';
    vitals.forEach(([id, label, unit]) => {
        const val = document.getElementById('v_' + id).value;
        if (val) {
            vitalsHtml += `
                <div style="background:#f1f5f9; border:1px solid #e2e8f0; border-radius:8px; padding:6px 12px; text-align:center; min-width:70px;">
                    <div style="font-size:9px; font-weight:700; color:#94a3b8; text-transform:uppercase;">${label}</div>
                    <div style="font-size:14px; font-weight:700; color:#1f5d96;">${val} <span style="font-size:9px; font-weight:400;">${unit}</span></div>
                </div>
            `;
        }
    });
    const vitalsSection = document.getElementById('rx_vitals_section');
    if (vitalsHtml) {
        document.getElementById('rx_vitals_grid').innerHTML = vitalsHtml;
        vitalsSection.style.display = 'block';
    } else vitalsSection.style.display = 'none';

    // Diagnosis
    document.getElementById('rx_diagnosis').textContent = selectedDx.map(d => d.name).join(' • ') || '—';

    // Symptoms
    const sx = document.getElementById('field_symptoms').value.trim();
    if (sx) {
        document.getElementById('rx_symptoms').textContent = sx;
        document.getElementById('rx_symptoms_section').style.display = 'block';
    } else document.getElementById('rx_symptoms_section').style.display = 'none';

    // Medications Table
    const medsRows = document.querySelectorAll('tr.med-row-active');
    let medsHtml = '';
    medsRows.forEach((row, idx) => {
        const inputs = row.querySelectorAll('input, select');
        const name = inputs[0].value;
        if (!name) return;
        const generic = inputs[1].value;
        const freq = inputs[2].value || '—';
        const route = inputs[3].value || '—';
        const duration = inputs[4].value || '—';
        
        medsHtml += `
            <tr style="${idx % 2 ? 'background:#f8fafc;' : ''}">
                <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#1f5d96;">${idx + 1}</td>
                <td style="padding:12px; border-bottom:1px solid #f1f5f9;">
                    <div style="font-weight:700; font-size:14px;">${name}</div>
                    ${generic ? `<div style="font-size:11px; color:#94a3b8;">${generic}</div>` : ''}
                </td>
                <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">${freq}</td>
                <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">${route}</td>
                <td style="padding:12px; border-bottom:1px solid #f1f5f9; font-size:13px;">${duration}</td>
            </tr>
        `;
    });
    document.getElementById('rx_meds_body').innerHTML = medsHtml || '<tr><td colspan="5" style="padding:30px; text-align:center; color:#94a3b8; font-style:italic;">No medications specified</td></tr>';

    window.print();
}
</script>
@endsection
