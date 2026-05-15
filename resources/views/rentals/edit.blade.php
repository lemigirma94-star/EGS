@extends('layouts.app')
@section('title', 'Edit Rental')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-pencil-square me-2" style="color: var(--accent);"></i>Edit Rental</h4>
    <a href="{{ route('rentals.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark" style="padding: 1.5rem;">
    <form method="POST" action="{{ route('rentals.update', $rental) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-dark">Customer *</label>
                <select name="customer_id" class="form-select form-select-dark" required>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id', $rental->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }} ({{ $customer->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Car *</label>
                <select name="car_id" class="form-select form-select-dark" required>
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}" {{ old('car_id', $rental->car_id) == $car->id ? 'selected' : '' }}>{{ $car->brand->name }} {{ $car->name }} - {{ $car->plate_number }} (${{ $car->price_per_day }}/day)</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Rental Date *</label>
                <input type="date" name="rental_date" class="form-control form-control-dark" value="{{ old('rental_date', $rental->rental_date->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Expected Return Date *</label>
                <input type="date" name="return_date" class="form-control form-control-dark" value="{{ old('return_date', $rental->return_date ? $rental->return_date->format('Y-m-d') : '') }}" required>
            </div>
            <div class="col-md-12">
                <label class="form-label-dark">Notes</label>
                <textarea name="notes" class="form-control form-control-dark" rows="2">{{ old('notes', $rental->notes) }}</textarea>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-1"></i>Update Rental</button>
            </div>
        </div>
    </form>
</div>
@endsection
