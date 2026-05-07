@extends('layouts.app')

@section('title', 'Edit Car')
@section('page-title', 'Edit Car')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit Car</h1>
        <div class="breadcrumb mt-1">
            <a href="{{ route('cars.index') }}">Cars</a> / Edit #{{ $car->id }}
        </div>
    </div>
    <a href="{{ route('cars.index') }}" class="btn-outline-ghost">&#8592; Back</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card-dark">
            <div class="card-header">{{ $car->brand }} {{ $car->model }} ({{ $car->year }})</div>
            <div class="card-body">
                <form method="POST" action="{{ route('cars.update', $car) }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Brand <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                   value="{{ old('brand', $car->brand) }}">
                            @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Model <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                                   value="{{ old('model', $car->model) }}">
                            @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Year <span style="color:var(--danger);">*</span></label>
                            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                                   value="{{ old('year', $car->year) }}" min="1900" max="{{ date('Y') + 1 }}">
                            @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Buy Price ($) <span style="color:var(--danger);">*</span></label>
                            <input type="number" step="0.01" name="price_buy"
                                   class="form-control @error('price_buy') is-invalid @enderror"
                                   value="{{ old('price_buy', $car->price_buy) }}">
                            @error('price_buy') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Sell Price ($) <span style="color:var(--danger);">*</span></label>
                            <input type="number" step="0.01" name="price_sell"
                                   class="form-control @error('price_sell') is-invalid @enderror"
                                   value="{{ old('price_sell', $car->price_sell) }}">
                            @error('price_sell') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Status <span style="color:var(--danger);">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="available" {{ old('status', $car->status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="pending"   {{ old('status', $car->status) === 'pending'   ? 'selected' : '' }}>Pending</option>
                                <option value="sold"      {{ old('status', $car->status) === 'sold'      ? 'selected' : '' }}>Sold</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div style="margin-top:24px; display:flex; gap:10px;">
                        <button type="submit" class="btn-accent">Update Car</button>
                        <a href="{{ route('cars.index') }}" class="btn-outline-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
