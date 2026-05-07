@extends('layouts.app')

@section('title', $customer->name)
@section('page-title', 'Customer Details')

@section('content')

<div class="page-header">
    <div>
        <h1>{{ $customer->name }}</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('customers.index') }}">Customers</a> / #{{ $customer->id }}</div>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('customers.edit', $customer) }}" class="btn-accent">Edit</a>
        <a href="{{ route('customers.index') }}" class="btn-outline-ghost">&#8592; Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card-dark">
            <div class="card-header">Contact Info</div>
            <div class="card-body" style="font-size:0.875rem;">
                <table style="width:100%;">
                    <tr><td style="color:var(--text-secondary); padding:8px 0; width:40%;">Phone</td><td>{{ $customer->phone ?? '—' }}</td></tr>
                    <tr><td style="color:var(--text-secondary); padding:8px 0;">Email</td><td>{{ $customer->email ?? '—' }}</td></tr>
                    <tr><td style="color:var(--text-secondary); padding:8px 0; vertical-align:top;">Address</td><td>{{ $customer->address ?? '—' }}</td></tr>
                    <tr><td style="color:var(--text-secondary); padding:8px 0;">Total Spent</td>
                        <td style="font-weight:700; color:#22c55e;">${{ number_format($customer->total_spent, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-dark">
            <div class="card-header">Purchase History ({{ $customer->sales->count() }} cars)</div>
            <div class="card-body" style="padding:0;">
                @if($customer->sales->isEmpty())
                    <p style="padding:20px; color:var(--text-muted);">No purchases yet.</p>
                @else
                <table class="table-dark-custom">
                    <thead>
                        <tr><th>Car</th><th>Sale Price</th><th>Date</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($customer->sales as $sale)
                        <tr>
                            <td>{{ $sale->car->full_name }}</td>
                            <td style="color:#22c55e; font-weight:600;">${{ number_format($sale->price, 2) }}</td>
                            <td style="color:var(--text-secondary);">{{ $sale->date->format('d M Y') }}</td>
                            <td><a href="{{ route('sales.show', $sale) }}" class="btn-outline-ghost" style="padding:3px 8px; font-size:0.78rem;">View</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
