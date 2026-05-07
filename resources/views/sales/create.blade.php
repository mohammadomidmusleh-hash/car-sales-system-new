@extends('layouts.app')

@section('title', 'Record Sale')
@section('page-title', 'Record Sale')

@section('content')

<div class="page-header">
    <div>
        <h1>Record a Sale</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('sales.index') }}">Sales</a> / New</div>
    </div>
    <a href="{{ route('sales.index') }}" class="btn-outline-ghost">&#8592; Back</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-header">Sale Details</div>
            <div class="card-body">

                @if($cars->isEmpty())
                    <p style="color:var(--text-muted);">No available cars to sell. <a href="{{ route('cars.index') }}" style="color:var(--accent);">Check inventory</a>.</p>
                @elseif($customers->isEmpty())
                    <p style="color:var(--text-muted);">No customers in the system. <a href="{{ route('customers.create') }}" style="color:var(--accent);">Add one first</a>.</p>
                @else
                <form method="POST" action="{{ route('sales.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Car <span style="color:var(--danger);">*</span></label>
                            <select name="car_id" class="form-select @error('car_id') is-invalid @enderror"
                                    id="carSelect">
                                <option value="">— Select Available Car —</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}"
                                            data-price="{{ $car->price_sell }}"
                                            {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                        {{ $car->full_name }} — asking ${{ number_format($car->price_sell, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Customer <span style="color:var(--danger);">*</span></label>
                            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                                <option value="">— Select Customer —</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Sale Price ($) <span style="color:var(--danger);">*</span></label>
                            <input type="number" step="0.01" name="price" id="salePrice"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}" placeholder="0.00">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Date <span style="color:var(--danger);">*</span></label>
                            <input type="date" name="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   value="{{ old('date', date('Y-m-d')) }}">
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3"
                                      class="form-control">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <div style="margin-top:24px; display:flex; gap:10px;">
                        <button type="submit" class="btn-accent">Save Sale</button>
                        <a href="{{ route('sales.index') }}" class="btn-outline-ghost">Cancel</a>
                    </div>
                </form>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-fill sale price from car's sell price
    document.getElementById('carSelect')?.addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        const price = option.getAttribute('data-price');
        if (price) {
            document.getElementById('salePrice').value = parseFloat(price).toFixed(2);
        }
    });
</script>
@endpush
