@extends('layouts.app')

@section('title', 'Sale Details')
@section('page-title', 'Sale Details')

@section('content')

<div class="page-header">
    <div>
        <h1>Sale #{{ $sale->id }}</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('sales.index') }}">Sales</a> / #{{ $sale->id }}</div>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('sales.edit', $sale) }}" class="btn-accent">Edit</a>
        <a href="{{ route('sales.index') }}" class="btn-outline-ghost">&#8592; Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card-dark">
            <div class="card-header">Sale Info</div>
            <div class="card-body" style="font-size:0.875rem;">
                <table style="width:100%;">
                    <tr><td style="color:var(--text-secondary);padding:8px 0;width:40%;">Car</td>
                        <td style="font-weight:600;">{{ $sale->car->full_name }}</td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Customer</td>
                        <td><a href="{{ route('customers.show', $sale->customer) }}" style="color:var(--accent);">{{ $sale->customer->name }}</a></td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Sale Price</td>
                        <td style="font-weight:700;color:#22c55e;">${{ number_format($sale->price, 2) }}</td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Date</td>
                        <td>{{ $sale->date->format('d M Y') }}</td></tr>
                    @if($sale->notes)
                    <tr><td style="color:var(--text-secondary);padding:8px 0;vertical-align:top;">Notes</td>
                        <td>{{ $sale->notes }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card-dark">
            <div class="card-header">Profit Breakdown</div>
            <div class="card-body" style="font-size:0.875rem;">
                @php
                    $purchasePrice = $sale->car->purchase?->price ?? 0;
                    $totalExpenses = $sale->car->expenses->sum('amount');
                    $profit        = $sale->price - $purchasePrice - $totalExpenses;
                @endphp
                <table style="width:100%;">
                    <tr>
                        <td style="color:var(--text-secondary);padding:10px 0;border-bottom:1px solid var(--card-border);">Sale Price</td>
                        <td style="text-align:right;font-weight:600;color:#22c55e;border-bottom:1px solid var(--card-border);">+${{ number_format($sale->price, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary);padding:10px 0;border-bottom:1px solid var(--card-border);">Purchase Cost</td>
                        <td style="text-align:right;font-weight:600;color:#ef4444;border-bottom:1px solid var(--card-border);">-${{ number_format($purchasePrice, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary);padding:10px 0;border-bottom:1px solid var(--card-border);">Expenses</td>
                        <td style="text-align:right;font-weight:600;color:#f59e0b;border-bottom:1px solid var(--card-border);">-${{ number_format($totalExpenses, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;padding:10px 0;font-size:1rem;">Net Profit</td>
                        <td style="text-align:right;font-weight:700;font-size:1.15rem;padding:10px 0;color:{{ $profit >= 0 ? '#22c55e' : '#ef4444' }};">
                            {{ $profit >= 0 ? '+' : '' }}${{ number_format($profit, 2) }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
