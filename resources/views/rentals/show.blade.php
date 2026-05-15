@extends('layouts.app')
@section('title', 'Rental Details')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-key-fill me-2" style="color: var(--accent);"></i>Rental #{{ $rental->id }}</h4>
    <a href="{{ route('rentals.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card-dark" style="padding: 1.5rem;">
            <h6 style="color: var(--accent); margin-bottom: 1rem; font-weight: 600;"><i class="bi bi-person me-2"></i>Customer Details</h6>
            <div class="row g-3">
                <div class="col-12"><span class="text-secondary d-block" style="font-size: 0.8rem;">Name</span><strong>{{ $rental->customer->name }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Email</span><strong>{{ $rental->customer->email }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Phone</span><strong>{{ $rental->customer->phone }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-dark" style="padding: 1.5rem;">
            <h6 style="color: var(--accent); margin-bottom: 1rem; font-weight: 600;"><i class="bi bi-car-front me-2"></i>Car Details</h6>
            <div class="row g-3">
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Car</span><strong>{{ $rental->car->brand->name }} {{ $rental->car->name }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Plate Number</span><strong style="color: var(--accent);">{{ $rental->car->plate_number }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Model</span><strong>{{ $rental->car->model }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Price/Day</span><strong>${{ number_format($rental->car->price_per_day, 2) }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card-dark" style="padding: 1.5rem;">
            <h6 style="color: var(--accent); margin-bottom: 1rem; font-weight: 600;"><i class="bi bi-calendar-check me-2"></i>Rental Information</h6>
            <div class="row g-3">
                <div class="col-md-3"><span class="text-secondary d-block" style="font-size: 0.8rem;">Rental Date</span><strong>{{ $rental->rental_date->format('M d, Y') }}</strong></div>
                <div class="col-md-3"><span class="text-secondary d-block" style="font-size: 0.8rem;">Expected Return</span><strong>{{ $rental->return_date ? $rental->return_date->format('M d, Y') : 'N/A' }}</strong></div>
                <div class="col-md-3"><span class="text-secondary d-block" style="font-size: 0.8rem;">Actual Return</span><strong>{{ $rental->actual_return_date ? $rental->actual_return_date->format('M d, Y') : 'Not returned' }}</strong></div>
                <div class="col-md-3"><span class="text-secondary d-block" style="font-size: 0.8rem;">Status</span><span class="badge-status badge-{{ strtolower($rental->status) }}">{{ $rental->status }}</span></div>
                <div class="col-md-3"><span class="text-secondary d-block" style="font-size: 0.8rem;">Total Cost</span><strong style="font-size: 1.25rem; color: var(--accent);">${{ number_format($rental->total_cost, 2) }}</strong></div>
                @if($rental->notes)
                <div class="col-12"><span class="text-secondary d-block" style="font-size: 0.8rem;">Notes</span><strong>{{ $rental->notes }}</strong></div>
                @endif
            </div>

            @if($rental->status === 'Ongoing')
            <div class="mt-3">
                <form action="{{ route('rentals.return', $rental) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirm car return?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-gold"><i class="bi bi-arrow-return-left me-1"></i>Return Car</button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
