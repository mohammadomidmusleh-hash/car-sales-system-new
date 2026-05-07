@extends('layouts.app')

@section('title', 'Purchases')
@section('page-title', 'Purchases')

@section('content')

<div class="page-header">
    <div>
        <h1>Purchases</h1>
        <div class="breadcrumb mt-1">Transactions / Purchases</div>
    </div>
    <a href="{{ route('purchases.create') }}" class="btn-accent">+ Record Purchase</a>
</div>

<div class="card-dark">
    <div class="card-body" style="padding:0;">
        @if($purchases->isEmpty())
            <p style="padding:30px; text-align:center; color:var(--text-muted);">
                No purchases recorded. <a href="{{ route('purchases.create') }}" style="color:var(--accent);">Record one</a>.
            </p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Car</th>
                    <th>Seller</th>
                    <th>Price Paid</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                <tr>
                    <td style="color:var(--text-muted);">{{ $purchase->id }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $purchase->car->brand }} {{ $purchase->car->model }}</div>
                        <div style="color:var(--text-secondary); font-size:0.78rem;">{{ $purchase->car->year }}</div>
                    </td>
                    <td style="color:var(--text-secondary);">{{ $purchase->seller_name }}</td>
                    <td style="font-weight:600; color:#ef4444;">${{ number_format($purchase->price, 2) }}</td>
                    <td style="color:var(--text-secondary);">{{ $purchase->date->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('purchases.show', $purchase) }}" class="btn-outline-ghost" style="padding:4px 10px;">View</a>
                            <a href="{{ route('purchases.edit', $purchase) }}" class="btn-outline-ghost" style="padding:4px 10px;">Edit</a>
                            <form method="POST" action="{{ route('purchases.destroy', $purchase) }}"
                                  onsubmit="return confirm('Delete this purchase record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger-ghost">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px 20px;">{{ $purchases->links() }}</div>
        @endif
    </div>
</div>

@endsection
