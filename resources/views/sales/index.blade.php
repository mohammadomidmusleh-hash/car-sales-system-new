@extends('layouts.app')

@section('title', 'Sales')
@section('page-title', 'Sales')

@section('content')

<div class="page-header">
    <div>
        <h1>Sales</h1>
        <div class="breadcrumb mt-1">Transactions / Sales</div>
    </div>
    <a href="{{ route('sales.create') }}" class="btn-accent">+ Record Sale</a>
</div>

<div class="card-dark">
    <div class="card-body" style="padding:0;">
        @if($sales->isEmpty())
            <p style="padding:30px; text-align:center; color:var(--text-muted);">
                No sales recorded. <a href="{{ route('sales.create') }}" style="color:var(--accent);">Record one</a>.
            </p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Car</th>
                    <th>Customer</th>
                    <th>Sale Price</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td style="color:var(--text-muted);">{{ $sale->id }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $sale->car->brand }} {{ $sale->car->model }}</div>
                        <div style="color:var(--text-secondary); font-size:0.78rem;">{{ $sale->car->year }}</div>
                    </td>
                    <td style="color:var(--text-secondary);">{{ $sale->customer->name }}</td>
                    <td style="font-weight:600; color:#22c55e;">${{ number_format($sale->price, 2) }}</td>
                    <td style="color:var(--text-secondary);">{{ $sale->date->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('sales.show', $sale) }}" class="btn-outline-ghost" style="padding:4px 10px;">View</a>
                            <a href="{{ route('sales.edit', $sale) }}" class="btn-outline-ghost" style="padding:4px 10px;">Edit</a>
                            <form method="POST" action="{{ route('sales.destroy', $sale) }}"
                                  onsubmit="return confirm('Delete this sale? Car will be reverted to available.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger-ghost">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px 20px;">{{ $sales->links() }}</div>
        @endif
    </div>
</div>

@endsection
