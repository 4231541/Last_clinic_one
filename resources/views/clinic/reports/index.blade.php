@extends('layouts.app')

@section('title', __('clinic.reports.title'))

@push('styles')
<style>
    @media print {
        /* Hide UI elements that shouldn't be printed */
        .sidebar, .navbar, .page-header-actions, .mobile-toggle, .sidebar-overlay, .stat-trend {
            display: none !important;
        }
        
        /* Reset margins and paddings for printing */
        body, .main-wrapper, .content-area, .app-container {
            padding: 0 !important;
            margin: 0 !important;
            background: white !important;
        }
        
        /* Adjust stats grid for printing */
        .stats-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 16px !important;
            margin-bottom: 24px !important;
        }
        
        /* Adjust cards for printing */
        .stat-card, .card {
            border: 1px solid #e5e7eb !important;
            box-shadow: none !important;
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
        
        /* Force background colors */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }
        
        /* Add a printable header */
        .page-header {
            border-bottom: 2px solid #000 !important;
            padding-bottom: 16px !important;
            margin-bottom: 24px !important;
        }
        
        .page-title {
            color: #000 !important;
            font-size: 24px !important;
        }
        
        /* Table styles for printing */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
        }
        
        .table th, .table td {
            border: 1px solid #e5e7eb !important;
            padding: 8px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ __('clinic.reports.title') }}</h1>
        <p class="page-subtitle">{{ __('clinic.reports.subtitle') }}</p>
    </div>
    <div class="page-header-actions d-flex gap-8 align-items-center">
        <form method="GET" action="{{ route('clinic.reports.index') }}" class="m-0">
            <select name="type" class="form-control" onchange="this.form.submit()">
                <option value="daily" {{ $type === 'daily' ? 'selected' : '' }}>{{ __('clinic.reports.daily') }}</option>
                <option value="monthly" {{ $type === 'monthly' ? 'selected' : '' }}>{{ __('clinic.reports.monthly') }}</option>
                <option value="yearly" {{ $type === 'yearly' ? 'selected' : '' }}>{{ __('clinic.reports.yearly') }}</option>
            </select>
        </form>
        <button type="button" class="btn btn-secondary d-flex align-items-center gap-4" onclick="window.print()">
            <i class="ph-bold ph-printer" style="font-size: 18px;"></i>
            {{ __('admin.common.print_report') }}
        </button>
    </div>
</div>

<div class="stats-grid mb-24">
    <div class="stat-card primary">
        <div class="stat-top">
            <span class="stat-label">{{ __('clinic.reports.total_consultations') }}</span>
            <div class="stat-icon"><i class="ph-fill ph-users-three"></i></div>
        </div>
        <div class="stat-value">{{ $completedAppointments }}</div>
    </div>
    <div class="stat-card success">
        <div class="stat-top">
            <span class="stat-label">{{ __('clinic.reports.total_revenue') }}</span>
            <div class="stat-icon"><i class="ph-fill ph-money"></i></div>
        </div>
        <div class="stat-value" dir="ltr">{{ number_format($totalRevenue, 0) }} {{ __('clinic.reports.egp') }}</div>
    </div>
    <div class="stat-card warning">
        <div class="stat-top">
            <span class="stat-label">{{ __('clinic.reports.total_expenses') }}</span>
            <div class="stat-icon"><i class="ph-fill ph-receipt"></i></div>
        </div>
        <div class="stat-value" dir="ltr">{{ number_format($totalExpenses, 0) }} {{ __('clinic.reports.egp') }}</div>
    </div>
    <div class="stat-card accent">
        <div class="stat-top">
            <span class="stat-label">{{ __('clinic.reports.net_profit') }}</span>
            <div class="stat-icon"><i class="ph-fill ph-chart-line-up"></i></div>
        </div>
        <div class="stat-value" dir="ltr">{{ number_format($netProfit, 0) }} {{ __('clinic.reports.egp') }}</div>
        @if($netProfit > 0)
        <div class="stat-trend up"><i class="ph-bold ph-trend-up"></i><span>{{ __('clinic.reports.net_profit') }}</span></div>
        @elseif($netProfit < 0)
        <div class="stat-trend down"><i class="ph-bold ph-trend-down"></i><span>{{ __('clinic.reports.net_profit') }}</span></div>
        @endif
    </div>
</div>

<div class="card mb-24">
    <div class="card-header">
        <h3 class="card-title">{{ __('clinic.reports.revenue_breakdown') }}</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('clinic.patients.name') }}</th>
                        <th>{{ __('clinic.reports.from') }}</th>
                        <th>{{ __('clinic.dashboard.time') }}</th>
                        <th>{{ __('clinic.reports.total_revenue') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->patient->full_name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }}</td>
                        <td dir="ltr">100 {{ __('clinic.reports.egp') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-16">{{ __('clinic.common.no_data') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mb-24">
    <div class="card-header">
        <h3 class="card-title">{{ app()->getLocale() === 'en' ? 'Expenses' : 'المصروفات' }}</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ app()->getLocale() === 'en' ? 'Title' : 'العنوان' }}</th>
                        <th>{{ app()->getLocale() === 'en' ? 'Date' : 'التاريخ' }}</th>
                        <th>{{ app()->getLocale() === 'en' ? 'Amount' : 'المبلغ' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->title }}</td>
                        <td>{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
                        <td dir="ltr">{{ number_format($expense->amount, 0) }} EGP</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-16">{{ app()->getLocale() === 'en' ? 'No expenses in this period.' : 'لا توجد مصروفات في هذه الفترة.' }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Report Notes</h3>
    </div>
    <div class="card-body">
        <p class="text-muted">This report is based on the selected period: <strong>{{ $type === 'daily' ? 'Today' : ($type === 'monthly' ? 'Current Month' : 'Current Year') }}</strong>.</p>
        <p class="text-muted text-sm mt-8">* Revenue shown is an estimate based on completed consultations (100 EGP per consultation average).</p>
    </div>
</div>
@endsection
