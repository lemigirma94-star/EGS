@extends('layouts.app')
@section('title', 'Customer Details')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-person me-2" style="color: var(--accent);"></i>{{ $customer->name }}</h4>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-dark" style="padding: 1.5rem; text-align: center;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(212, 175, 55, 0.15); color: var(--accent); font-size: 2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>
            <h5 style="color: var(--accent);">{{ $customer->name }}</h5>
            <p class="text-secondary mb-0" style="font-size: 0.85rem;">Customer since {{ $customer->created_at->format('M Y') }}</p>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card-dark" style="padding: 1.5rem;">
            <h6 style="color: var(--accent); margin-bottom: 1rem; font-weight: 600;">Customer Information</h6>
            <div class="row g-3">
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Email</span><strong>{{ $customer->email }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Phone</span><strong>{{ $customer->phone }}</strong></div>
                <div class="col-12"><span class="text-secondary d-block" style="font-size: 0.8rem;">Address</span><strong>{{ $customer->address }}</strong></div>
                <div class="col-6"><span class="text-secondary d-block" style="font-size: 0.8rem;">Total Rentals</span><strong>{{ $customer->rentals->count() }}</strong></div>
            </div>
        </div>

        @if($customer->rentals->count() > 0)
        <div class="card-dark mt-3" style="padding: 0; overflow: hidden;">
            <div style="padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-color);">
                <h6 style="margin: 0; font-weight: 600;">Rental History</h6>
            </div>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead><tr><th>Car</th><th>Date</th><th>Status</th><th>Cost</th></tr></thead>
                    <tbody>
                        @foreach($customer->rentals as $rental)
                        <tr>
                            <td>{{ $rental->car->name }} ({{ $rental->car->plate_number }})</td>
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
