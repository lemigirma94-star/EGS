@extends('layouts.app')
@section('title', 'Cars Management')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-car-front me-2" style="color: var(--accent);"></i>Cars</h4>
    <a href="{{ route('cars.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg me-1"></i>Add Car
    </a>
</div>

<!-- Search & Filter -->
<div class="card-dark mb-4" style="padding: 1rem 1.25rem;">
    <form method="GET" action="{{ route('cars.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-dark" placeholder="Search cars..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-dark">
                <option value="">All Status</option>
                <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Rented" {{ request('status') == 'Rented' ? 'selected' : '' }}>Rented</option>
                <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="brand_id" class="form-select form-select-dark">
                <option value="">All Brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-gold btn-sm flex-fill"><i class="bi bi-search"></i></button>
            <a href="{{ route('cars.index') }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-x-lg"></i></a>
        </div>
    </form>
</div>

<!-- Cars Table -->
<div class="card-dark" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Car Name</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Plate Number</th>
                    <th>Price/Day</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cars as $car)
                    <tr>
                        <td>
                            @if($car->image)
                                <img src="{{ asset('storage/' . $car->image) }}" class="car-image" alt="{{ $car->name }}">
                            @else
                                <div class="car-image-placeholder"><i class="bi bi-car-front"></i></div>
                            @endif
                        </td>
                        <td><strong>{{ $car->name }}</strong></td>
                        <td>{{ $car->brand->name }}</td>
                        <td>{{ $car->model }}</td>
                        <td><code style="color: var(--accent);">{{ $car->plate_number }}</code></td>
                        <td>${{ number_format($car->price_per_day, 2) }}</td>
                        <td><span class="badge-status badge-{{ strtolower($car->status) }}">{{ $car->status }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('cars.show', $car) }}" class="btn btn-sm btn-outline-gold" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('cars.edit', $car) }}" class="btn btn-sm btn-outline-gold" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Delete this car?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="border: 1px solid #EF4444; color: #EF4444; border-radius: 8px;" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4" style="color: var(--text-secondary);">
                            <i class="bi bi-car-front" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            No cars found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $cars->appends(request()->query())->links() }}
</div>
@endsection
