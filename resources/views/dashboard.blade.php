@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-grid-1x2-fill me-2" style="color: var(--accent);"></i>Dashboard Overview</h4>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon gold"><i class="bi bi-car-front-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_cars'] }}</div>
                <div class="stat-label">Total Cars</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['available_cars'] }}</div>
                <div class="stat-label">Available Cars</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon red"><i class="bi bi-key-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['rented_cars'] }}</div>
                <div class="stat-label">Rented Cars</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon orange"><i class="bi bi-wrench-adjustable"></i></div>
            <div>
                <div class="stat-value">{{ $stats['maintenance_cars'] }}</div>
                <div class="stat-label">In Maintenance</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_customers'] }}</div>
                <div class="stat-label">Total Customers</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon purple"><i class="bi bi-calendar-check"></i></div>
            <div>
                <div class="stat-value">{{ $stats['total_bookings'] }}</div>
                <div class="stat-label">Total Bookings</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon blue"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value">{{ $stats['active_rentals'] }}</div>
                <div class="stat-label">Active Rentals</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card-dark stat-card">
            <div class="stat-icon gold"><i class="bi bi-currency-dollar"></i></div>
            <div>
                <div class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Rentals -->
<div class="card-dark" style="padding: 0; overflow: hidden;">
    <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color);">
        <h6 style="margin: 0; font-weight: 600;"><i class="bi bi-clock-history me-2" style="color: var(--accent);"></i>Recent Rentals</h6>
    </div>
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Rental Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Cost</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRentals as $rental)
                    <tr>
                        <td>{{ $rental->customer->name }}</td>
                        <td>{{ $rental->car->name }} ({{ $rental->car->plate_number }})</td>
                        <td>{{ $rental->rental_date->format('M d, Y') }}</td>
                        <td>{{ $rental->return_date ? $rental->return_date->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            <span class="badge-status badge-{{ strtolower($rental->status) }}">
                                {{ $rental->status }}
                            </span>
                        </td>
                        <td>${{ number_format($rental->total_cost, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4" style="color: var(--text-secondary);">
                            <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            No rentals yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
