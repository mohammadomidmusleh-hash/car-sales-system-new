@extends('layouts.app')

@section('title', 'Edit Sale')
@section('page-title', 'Edit Sale')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Sale #{{ $sale->id }}</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('sales.index') }}">Sales</a> / Edit</div>
    </div>
    <a href="{{ route('sales.index') }}" class="btn-outline-ghost">&#8592; Back</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-header">Edit Sale Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('sales.update', $sale) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Car <span style="color:var(--danger);">*</span></label>
                            <select name="car_id" class="form-select @error('car_id') is-invalid @enderror">
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}"
                                        {{ old('car_id', $sale->car_id) == $car->id ? 'selected' : '' }}>
                                        {{ $car->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Customer <span style="color:var(--danger);">*</span></label>
                            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Sale Price ($)</label>
                            <input type="number" step="0.01" name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $sale->price) }}">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   value="{{ old('date', $sale->date->format('Y-m-d')) }}">
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3"
                                      class="form-control">{{ old('notes', $sale->notes) }}</textarea>
                        </div>
                    </div>
                    <div style="margin-top:24px; display:flex; gap:10px;">
                        <button type="submit" class="btn-accent">Update Sale</button>
                        <a href="{{ route('sales.index') }}" class="btn-outline-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
