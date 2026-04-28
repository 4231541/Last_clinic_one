@extends('layouts.app')

@section('title', __('clinic.appointments.add_new'))

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ __('clinic.appointments.add_new') }}</h1>
        <p class="page-subtitle">Schedule a new patient appointment</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('clinic.appointments.index') }}" class="btn btn-secondary">
            <i class="ph-bold ph-arrow-left"></i>
            <span>{{ __('clinic.common.back') }}</span>
        </a>
    </div>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <form action="{{ route('clinic.appointments.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="patient_id">{{ __('clinic.appointments.patient') }} <span class="text-danger">*</span></label>
                <select name="patient_id" id="patient_id" class="form-control" required>
                    <option value="">{{ __('clinic.appointments.select_patient') }}</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->full_name }} — {{ $patient->phone }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label" for="doctor_id">{{ __('clinic.appointments.doctor') }} <span class="text-danger">*</span></label>
                <select name="doctor_id" id="doctor_id" class="form-control" required>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            Dr. {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="appointment_date">{{ __('clinic.appointments.date') }} <span class="text-danger">*</span></label>
                    <input type="date" name="appointment_date" id="appointment_date" class="form-control" value="{{ old('appointment_date', date('Y-m-d')) }}" required>
                    @error('appointment_date') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="start_time">{{ __('clinic.appointments.time') }} <span class="text-danger">*</span></label>
                    <input type="time" name="start_time" id="start_time" class="form-control" value="{{ old('start_time') }}" required>
                    @error('start_time') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="source">{{ __('clinic.appointments.source') }} <span class="text-danger">*</span></label>
                    <select name="source" id="source" class="form-control" required>
                        <option value="clinic" {{ old('source') == 'clinic' ? 'selected' : '' }}>{{ __('clinic.appointments.clinic') }}</option>
                        <option value="online" {{ old('source') == 'online' ? 'selected' : '' }}>{{ __('clinic.appointments.online') }}</option>
                    </select>
                    @error('source') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group d-flex align-center" style="margin-top: 28px;">
                    <label class="d-flex align-center gap-8 cursor-pointer">
                        <input type="checkbox" name="is_paid" id="is_paid" value="1" {{ old('is_paid') ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <span class="fw-500">{{ __('clinic.appointments.is_paid_label') }}</span>
                    </label>
                </div>
            </div>
            <div class="form-group mt-16">
                <label class="form-label" for="notes">{{ __('clinic.appointments.notes') }}</label>
                <textarea name="notes" id="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
            <div class="d-flex justify-end gap-12 mt-24" style="border-top: 1px solid var(--clr-n-200); padding-top: 16px;">
                <button type="submit" class="btn btn-primary">
                    <i class="ph-bold ph-check"></i>
                    <span>{{ __('clinic.appointments.confirm_btn') }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
