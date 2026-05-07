@extends('layouts.app')

@section('title', 'Cars')
@section('page-title', 'Cars')

@section('content')

<div class="page-header">
    <div>
        <h1>Cars</h1>
        <div class="breadcrumb mt-1">Inventory / Cars</div>
    </div>
    <a href="{{ route('cars.create') }}" class="btn-accent">+ Add Car</a>
</div>

{{-- Filters --}}
<div class="card-dark mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="{{ route('cars.index') }}" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:180px;">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Brand or model..."
                    value="{{ request('search') }}">
            </div>
            <div style="min-width:140px;">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="sold" {{ request('status') === 'sold'      ? 'selected' : '' }}>Sold</option>
                    <option value="pending" {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn-accent">Filter</button>
                <a href="{{ route('cars.index') }}" class="btn-outline-ghost">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card-dark">
    <div class="card-body" style="padding:0;">
        @if($cars->isEmpty())
        <p style="padding:30px; text-align:center; color:var(--text-muted);">No cars found. <a href="{{ route('cars.create') }}" style="color:var(--accent);">Add one</a>.</p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand / Model</th>
                    <th>Year</th>
                    <th>Buy Price</th>
                    <th>Sell Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cars as $car)
                <tr>
                    <td style="color:var(--text-muted);">{{ $car->id }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $car->brand }}</div>
                        <div style="color:var(--text-secondary); font-size:0.8rem;">{{ $car->model }}</div>
                    </td>
                    <td style="color:var(--text-secondary);">{{ $car->year }}</td>
                    <td>${{ number_format($car->price_buy, 2) }}</td>
                    <td style="color:#22c55e;">${{ number_format($car->price_sell, 2) }}</td>
                    <td>
                        <span class="badge-{{ $car->status }}">{{ ucfirst($car->status) }}</span>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('cars.show', $car) }}" class="btn-outline-ghost" style="padding:4px 10px;">View</a>
                            <a href="{{ route('cars.edit', $car) }}" class="btn-outline-ghost" style="padding:4px 10px;">Edit</a>
                            <form method="POST" action="{{ route('cars.destroy', $car) }}"
                                onsubmit="return confirm('Delete this car?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger-ghost">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding:16px 20px;">
            {{ $cars->links() }}
        </div>
        @endif
    </div>
</div>

@endsection