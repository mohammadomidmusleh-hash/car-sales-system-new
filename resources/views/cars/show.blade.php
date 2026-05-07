@extends('layouts.app')

@section('title', $car->full_name)
@section('page-title', 'Car Details')

@section('content')

<div class="page-header">
    <div>
        <h1>{{ $car->full_name }}</h1>
        <div class="breadcrumb mt-1">
            <a href="{{ route('cars.index') }}">Cars</a> / #{{ $car->id }}
        </div>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('cars.edit', $car) }}" class="btn-accent">Edit</a>
        <a href="{{ route('cars.index') }}" class="btn-outline-ghost">&#8592; Back</a>
    </div>
</div>

<div class="row g-3">
    {{-- Car info --}}
    <div class="col-md-5">
        <div class="card-dark mb-3">
            <div class="card-header">Car Info</div>
            <div class="card-body">
                <table style="width:100%; font-size:0.875rem;">
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0; width:40%;">Brand</td>
                        <td style="font-weight:500;">{{ $car->brand }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Model</td>
                        <td>{{ $car->model }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Year</td>
                        <td>{{ $car->year }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Buy Price</td>
                        <td>${{ number_format($car->price_buy, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Sell Price</td>
                        <td style="color:#22c55e; font-weight:600;">${{ number_format($car->price_sell, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Status</td>
                        <td><span class="badge-{{ $car->status }}">{{ ucfirst($car->status) }}</span></td>
                    </tr>
                    @if($car->profit !== null)
                    <tr>
                        <td style="color:var(--text-secondary); padding:8px 0;">Net Profit</td>
                        <td style="font-weight:700; color:{{ $car->profit >= 0 ? '#22c55e' : '#ef4444' }};">
                            {{ $car->profit >= 0 ? '+' : '' }}${{ number_format($car->profit, 2) }}
                        </td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Purchase + Sale --}}
    <div class="col-md-7">
        @if($car->purchase)
        <div class="card-dark mb-3">
            <div class="card-header">Purchase Record</div>
            <div class="card-body" style="font-size:0.875rem;">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Seller</div>
                        <div style="font-weight:500;">{{ $car->purchase->seller_name }}</div>
                    </div>
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Price Paid</div>
                        <div style="font-weight:500; color:#ef4444;">${{ number_format($car->purchase->price, 2) }}</div>
                    </div>
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Date</div>
                        <div>{{ $car->purchase->date->format('d M Y') }}</div>
                    </div>
                    @if($car->purchase->notes)
                    <div class="col-12">
                        <div style="color:var(--text-secondary);">Notes</div>
                        <div>{{ $car->purchase->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if($car->sale)
        <div class="card-dark mb-3">
            <div class="card-header">Sale Record</div>
            <div class="card-body" style="font-size:0.875rem;">
                <div class="row g-2">
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Customer</div>
                        <div style="font-weight:500;">{{ $car->sale->customer->name }}</div>
                    </div>
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Sale Price</div>
                        <div style="font-weight:500; color:#22c55e;">${{ number_format($car->sale->price, 2) }}</div>
                    </div>
                    <div class="col-6">
                        <div style="color:var(--text-secondary);">Date</div>
                        <div>{{ $car->sale->date->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Expenses --}}
        @if($car->expenses->isNotEmpty())
        <div class="card-dark">
            <div class="card-header">Expenses</div>
            <div class="card-body" style="padding:0;">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($car->expenses as $expense)
                        <tr>
                            <td>{{ $expense->description }}</td>
                            <td style="color:#f59e0b;">${{ number_format($expense->amount, 2) }}</td>
                            <td style="color:var(--text-secondary);">{{ $expense->date->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td style="font-weight:600;">Total</td>
                            <td style="font-weight:700; color:#ef4444;">${{ number_format($car->expenses->sum('amount'), 2) }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
