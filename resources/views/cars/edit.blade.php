@extends('layouts.app')
@section('title', 'Edit Car')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-pencil-square me-2" style="color: var(--accent);"></i>Edit Car</h4>
    <a href="{{ route('cars.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark" style="padding: 1.5rem;">
    <form method="POST" action="{{ route('cars.update', $car) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-dark">Car Name *</label>
                <input type="text" name="name" class="form-control form-control-dark" value="{{ old('name', $car->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Model Year *</label>
                <input type="text" name="model" class="form-control form-control-dark" value="{{ old('model', $car->model) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Brand *</label>
                <select name="brand_id" class="form-select form-select-dark" required>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $car->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Plate Number *</label>
                <input type="text" name="plate_number" class="form-control form-control-dark" value="{{ old('plate_number', $car->plate_number) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Price Per Day ($) *</label>
                <input type="number" name="price_per_day" step="0.01" class="form-control form-control-dark" value="{{ old('price_per_day', $car->price_per_day) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Status *</label>
                <select name="status" class="form-select form-select-dark" required>
                    <option value="Available" {{ old('status', $car->status) == 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Rented" {{ old('status', $car->status) == 'Rented' ? 'selected' : '' }}>Rented</option>
                    <option value="Maintenance" {{ old('status', $car->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label-dark">Car Image</label>
                @if($car->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $car->image) }}" class="car-image" alt="{{ $car->name }}">
                        <span class="ms-2 text-secondary" style="font-size: 0.8rem;">Current image</span>
                    </div>
                @endif
                <input type="file" name="image" class="form-control form-control-dark" accept="image/*">
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-1"></i>Update Car</button>
            </div>
        </div>
    </form>
</div>
@endsection
