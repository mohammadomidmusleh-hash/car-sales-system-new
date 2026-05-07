@extends('layouts.app')

@section('title', 'Purchase Details')
@section('page-title', 'Purchase Details')

@section('content')

<div class="page-header">
    <div>
        <h1>Purchase #{{ $purchase->id }}</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('purchases.index') }}">Purchases</a> / #{{ $purchase->id }}</div>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('purchases.edit', $purchase) }}" class="btn-accent">Edit</a>
        <a href="{{ route('purchases.index') }}" class="btn-outline-ghost">&#8592; Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card-dark">
            <div class="card-header">Purchase Info</div>
            <div class="card-body" style="font-size:0.875rem;">
                <table style="width:100%;">
                    <tr><td style="color:var(--text-secondary);padding:8px 0;width:40%;">Car</td>
                        <td style="font-weight:600;">{{ $purchase->car->full_name }}</td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Seller</td>
                        <td>{{ $purchase->seller_name }}</td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Price Paid</td>
                        <td style="font-weight:700;color:#ef4444;">${{ number_format($purchase->price, 2) }}</td></tr>
                    <tr><td style="color:var(--text-secondary);padding:8px 0;">Date</td>
                        <td>{{ $purchase->date->format('d M Y') }}</td></tr>
                    @if($purchase->notes)
                    <tr><td style="color:var(--text-secondary);padding:8px 0;vertical-align:top;">Notes</td>
                        <td>{{ $purchase->notes }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    @if($purchase->car->expenses->isNotEmpty())
    <div class="col-md-7">
        <div class="card-dark">
            <div class="card-header">Car Expenses (after purchase)</div>
            <div class="card-body" style="padding:0;">
                <table class="table-dark-custom">
                    <thead>
                        <tr><th>Description</th><th>Amount</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @foreach($purchase->car->expenses as $expense)
                        <tr>
                            <td>{{ $expense->description }}</td>
                            <td style="color:#f59e0b;">${{ number_format($expense->amount, 2) }}</td>
                            <td style="color:var(--text-secondary);">{{ $expense->date->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td style="font-weight:600;">Total</td>
                            <td style="font-weight:700;color:#f59e0b;">${{ number_format($purchase->car->expenses->sum('amount'), 2) }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
