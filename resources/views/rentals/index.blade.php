@extends('layouts.app')
@section('title', 'Rentals Management')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-key-fill me-2" style="color: var(--accent);"></i>Rentals</h4>
    <a href="{{ route('rentals.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg me-1"></i>New Rental
    </a>
</div>

<!-- Search & Filter -->
<div class="card-dark mb-4" style="padding: 1rem 1.25rem;">
    <form method="GET" action="{{ route('rentals.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-dark" placeholder="Search by customer or car..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-dark">
                <option value="">All Status</option>
                <option value="Ongoing" {{ request('status') == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                <option value="Returned" {{ request('status') == 'Returned' ? 'selected' : '' }}>Returned</option>
                <option value="Overdue" {{ request('status') == 'Overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-gold btn-sm flex-fill"><i class="bi bi-search me-1"></i>Filter</button>
            <a href="{{ route('rentals.index') }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-x-lg"></i></a>
        </div>
    </form>
</div>

<!-- Rentals Table -->
<div class="card-dark" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Car</th>
                    <th>Rental Date</th>
                    <th>Return Date</th>
                    <th>Total Cost</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rentals as $rental)
                    <tr>
                        <td>{{ $rental->id }}</td>
                        <td><strong>{{ $rental->customer->name }}</strong></td>
                        <td>{{ $rental->car->name }} <small class="text-secondary">({{ $rental->car->plate_number }})</small></td>
                        <td>{{ $rental->rental_date->format('M d, Y') }}</td>
                        <td>{{ $rental->return_date ? $rental->return_date->format('M d, Y') : 'N/A' }}</td>
                        <td>${{ number_format($rental->total_cost, 2) }}</td>
                        <td><span class="badge-status badge-{{ strtolower($rental->status) }}">{{ $rental->status }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('rentals.show', $rental) }}" class="btn btn-sm btn-outline-gold" title="View"><i class="bi bi-eye"></i></a>
                                @if($rental->status === 'Ongoing')
                                    <a href="{{ route('rentals.edit', $rental) }}" class="btn btn-sm btn-outline-gold" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('rentals.return', $rental) }}" method="POST" onsubmit="return confirm('Confirm car return?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm" style="background: rgba(16, 185, 129, 0.15); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px;" title="Return Car">
                                            <i class="bi bi-arrow-return-left"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('rentals.destroy', $rental) }}" method="POST" onsubmit="return confirm('Delete this rental?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="border: 1px solid #EF4444; color: #EF4444; border-radius: 8px;" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4" style="color: var(--text-secondary);">
                            <i class="bi bi-key" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            No rentals found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $rentals->appends(request()->query())->links() }}
</div>
@endsection
