@extends('layouts.app')
@section('title', 'Add New Car')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-plus-circle me-2" style="color: var(--accent);"></i>Add New Car</h4>
    <a href="{{ route('cars.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark" style="padding: 1.5rem;">
    <form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-dark">Car Name *</label>
                <input type="text" name="name" class="form-control form-control-dark" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Model Year *</label>
                <input type="text" name="model" class="form-control form-control-dark" value="{{ old('model') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Brand *</label>
                <select name="brand_id" class="form-select form-select-dark" required>
                    <option value="">Select Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Plate Number *</label>
                <input type="text" name="plate_number" class="form-control form-control-dark" value="{{ old('plate_number') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Price Per Day ($) *</label>
                <input type="number" name="price_per_day" step="0.01" class="form-control form-control-dark" value="{{ old('price_per_day') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Status *</label>
                <select name="status" class="form-select form-select-dark" required>
                    <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Rented" {{ old('status') == 'Rented' ? 'selected' : '' }}>Rented</option>
                    <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label-dark">Car Image</label>
                <input type="file" name="image" class="form-control form-control-dark" accept="image/*">
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-1"></i>Add Car</button>
            </div>
        </div>
    </form>
</div>
@endsection
