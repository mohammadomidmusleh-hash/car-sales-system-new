@extends('layouts.app')

@section('title', 'Profit Report')
@section('page-title', 'Profit Report')

@push('styles')
<style>
    .profit-row-positive td { }
    .profit-row-negative { background: rgba(239,68,68,0.03); }
    .totals-row td { font-weight: 700; border-top: 2px solid var(--card-border) !important; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1>Profit Report</h1>
        <div class="breadcrumb mt-1">Reports / Profits</div>
    </div>
</div>

{{-- Date filter --}}
<div class="card-dark mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="{{ route('reports.profits') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div>
                <label class="form-label">From Date</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}" style="width:160px;">
            </div>
            <div>
                <label class="form-label">To Date</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}" style="width:160px;">
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn-accent">Filter</button>
                <a href="{{ route('reports.profits') }}" class="btn-outline-ghost">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Summary stat cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue">&#9670;</div>
            <div>
                <div class="stat-value">{{ $rows->count() }}</div>
                <div class="stat-label">Total Sales</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">&#9650;</div>
            <div>
                <div class="stat-value" style="font-size:1.2rem;">${{ number_format($totals['revenue'], 0) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red">&#9660;</div>
            <div>
                <div class="stat-value" style="font-size:1.2rem;">${{ number_format($totals['costs'] + $totals['expenses'], 0) }}</div>
                <div class="stat-label">Total Costs + Expenses</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon {{ $totals['profit'] >= 0 ? 'green' : 'red' }}">&#9654;</div>
            <div>
                <div class="stat-value" style="font-size:1.2rem; color:{{ $totals['profit'] >= 0 ? '#22c55e' : '#ef4444' }};">
                    {{ $totals['profit'] >= 0 ? '+' : '' }}${{ number_format($totals['profit'], 0) }}
                </div>
                <div class="stat-label">Net Profit</div>
            </div>
        </div>
    </div>
</div>

{{-- Detail table --}}
<div class="card-dark">
    <div class="card-header">Per-Sale Breakdown</div>
    <div class="card-body" style="padding:0;">
        @if($rows->isEmpty())
            <p style="padding:30px; text-align:center; color:var(--text-muted);">No sales in the selected date range.</p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Car</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th style="text-align:right;">Sale Price</th>
                    <th style="text-align:right;">Buy Cost</th>
                    <th style="text-align:right;">Expenses</th>
                    <th style="text-align:right;">Profit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                <tr class="{{ $row['profit'] < 0 ? 'profit-row-negative' : '' }}">
                    <td style="color:var(--text-muted);">{{ $row['sale']->id }}</td>
                    <td>
                        <div style="font-weight:500;">{{ $row['sale']->car->brand }} {{ $row['sale']->car->model }}</div>
                        <div style="color:var(--text-secondary); font-size:0.78rem;">{{ $row['sale']->car->year }}</div>
                    </td>
                    <td style="color:var(--text-secondary);">{{ $row['sale']->customer->name }}</td>
                    <td style="color:var(--text-secondary);">{{ $row['sale']->date->format('d M Y') }}</td>
                    <td style="text-align:right; color:#22c55e; font-weight:600;">${{ number_format($row['sale']->price, 2) }}</td>
                    <td style="text-align:right; color:#ef4444;">${{ number_format($row['purchase_price'], 2) }}</td>
                    <td style="text-align:right; color:#f59e0b;">${{ number_format($row['expenses'], 2) }}</td>
                    <td style="text-align:right; font-weight:700; color:{{ $row['profit'] >= 0 ? '#22c55e' : '#ef4444' }};">
                        {{ $row['profit'] >= 0 ? '+' : '' }}${{ number_format($row['profit'], 2) }}
                    </td>
                </tr>
                @endforeach

                {{-- Totals row --}}
                <tr class="totals-row">
                    <td colspan="4" style="color:var(--text-secondary);">TOTALS ({{ $rows->count() }} sales)</td>
                    <td style="text-align:right; color:#22c55e;">${{ number_format($totals['revenue'], 2) }}</td>
                    <td style="text-align:right; color:#ef4444;">${{ number_format($totals['costs'], 2) }}</td>
                    <td style="text-align:right; color:#f59e0b;">${{ number_format($totals['expenses'], 2) }}</td>
                    <td style="text-align:right; font-size:1.05rem; color:{{ $totals['profit'] >= 0 ? '#22c55e' : '#ef4444' }};">
                        {{ $totals['profit'] >= 0 ? '+' : '' }}${{ number_format($totals['profit'], 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
        @endif
    </div>
</div>

@endsection
