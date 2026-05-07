@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')

<div class="page-header">
    <div>
        <h1>Customers</h1>
        <div class="breadcrumb mt-1">Inventory / Customers</div>
    </div>
    <a href="{{ route('customers.create') }}" class="btn-accent">+ Add Customer</a>
</div>

{{-- Search --}}
<div class="card-dark mb-4">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" action="{{ route('customers.index') }}" style="display:flex; gap:12px; align-items:flex-end;">
            <div style="flex:1;">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Name, phone or email..."
                       value="{{ request('search') }}">
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn-accent">Search</button>
                <a href="{{ route('customers.index') }}" class="btn-outline-ghost">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card-dark">
    <div class="card-body" style="padding:0;">
        @if($customers->isEmpty())
            <p style="padding:30px; text-align:center; color:var(--text-muted);">No customers found.</p>
        @else
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Cars Bought</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td style="color:var(--text-muted);">{{ $customer->id }}</td>
                    <td style="font-weight:600;">{{ $customer->name }}</td>
                    <td style="color:var(--text-secondary);">{{ $customer->phone ?? '—' }}</td>
                    <td style="color:var(--text-secondary);">{{ $customer->email ?? '—' }}</td>
                    <td>
                        <span style="background:rgba(59,130,246,0.15); color:#3b82f6; padding:3px 10px; border-radius:12px; font-size:0.78rem; font-weight:600;">
                            {{ $customer->sales_count }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('customers.show', $customer) }}" class="btn-outline-ghost" style="padding:4px 10px;">View</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn-outline-ghost" style="padding:4px 10px;">Edit</a>
                            <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                  onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger-ghost">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:16px 20px;">{{ $customers->links() }}</div>
        @endif
    </div>
</div>

@endsection
