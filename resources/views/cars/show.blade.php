@extends('layouts.app')
@section('title', 'Car Details')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-car-front me-2" style="color: var(--accent);"></i>{{ $car->name }}</h4>
    <a href="{{ route('cars.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-dark" style="padding: 1.5rem; text-align: center;">
            @if($car->image)
                <img src="{{ asset('storage/' . $car->image) }}" style="width: 100%; border-radius: 12px; max-height: 250px; object-fit: cover;" alt="{{ $car->name }}">
            @else
                <div style="width: 100%; height: 200px; background: var(--bg-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-car-front" style="font-size: 4rem; color: var(--text-secondary);"></i>
                </div>
            @endif
            <h4 class="mt-3" style="color: var(--accent);">{{ $car->name }}</h4>
            <span class="badge-status badge-{{ strtolower($car->status) }}">{{ $car->status }}</span>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-dark" style="padding: 1.5rem;">
            <h6 style="color: var(--accent); margin-bottom: 1rem; font-weight: 600;">Car Information</h6>
            <div class="row g-3">
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Brand</span><strong>{{ $car->brand->name }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Model Year</span><strong>{{ $car->model }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Plate Number</span><strong style="color: var(--accent);">{{ $car->plate_number }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Price Per Day</span><strong>${{ number_format($car->price_per_day, 2) }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Total Rentals</span><strong>{{ $car->rentals->count() }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Added On</span><strong>{{ $car->created_at->format('M d, Y') }}</strong></div>
            </div>
        </div>

        @if($car->rentals->count() > 0)
        <div class="card-dark mt-3" style="padding: 0; overflow: hidden;">
            <div style="padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-color);">
                <h6 style="margin: 0; font-weight: 600;">Rental History</h6>
            </div>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead><tr><th>Customer</th><th>Date</th><th>Status</th><th>Cost</th></tr></thead>
                    <tbody>
                        @foreach($car->rentals as $rental)
                        <tr>
                            <td>{{ $rental->customer->name }}</td>
                            <td>{{ $rental->rental_date->format('M d, Y') }}</td>
                            <td><span class="badge-status badge-{{ strtolower($rental->status) }}">{{ $rental->status }}</span></td>
                            <td>${{ number_format($rental->total_cost, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
