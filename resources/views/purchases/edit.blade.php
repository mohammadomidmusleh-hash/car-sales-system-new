@extends('layouts.app')

@section('title', 'Edit Purchase')
@section('page-title', 'Edit Purchase')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Purchase #{{ $purchase->id }}</h1>
        <div class="breadcrumb mt-1"><a href="{{ route('purchases.index') }}">Purchases</a> / Edit</div>
    </div>
    <a href="{{ route('purchases.index') }}" class="btn-outline-ghost">&#8592; Back</a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card-dark">
            <div class="card-header">Edit Purchase Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('purchases.update', $purchase) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Car <span style="color:var(--danger);">*</span></label>
                            <select name="car_id" class="form-select @error('car_id') is-invalid @enderror">
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}"
                                        {{ old('car_id', $purchase->car_id) == $car->id ? 'selected' : '' }}>
                                        {{ $car->full_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Seller Name <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="seller_name"
                                   class="form-control @error('seller_name') is-invalid @enderror"
                                   value="{{ old('seller_name', $purchase->seller_name) }}">
                            @error('seller_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Price Paid ($)</label>
                            <input type="number" step="0.01" name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $purchase->price) }}">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   value="{{ old('date', $purchase->date->format('Y-m-d')) }}">
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" rows="3"
                                      class="form-control">{{ old('notes', $purchase->notes) }}</textarea>
                        </div>
                    </div>
                    <div style="margin-top:24px; display:flex; gap:10px;">
                        <button type="submit" class="btn-accent">Update Purchase</button>
                        <a href="{{ route('purchases.index') }}" class="btn-outline-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
