@extends('layouts.app')
@section('title', 'Customers Management')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-people-fill me-2" style="color: var(--accent);"></i>Customers</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg me-1"></i>Add Customer
    </a>
</div>

<!-- Search -->
<div class="card-dark mb-4" style="padding: 1rem 1.25rem;">
    <form method="GET" action="{{ route('customers.index') }}" class="row g-2 align-items-end">
        <div class="col-md-9">
            <input type="text" name="search" class="form-control form-control-dark" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-gold btn-sm flex-fill"><i class="bi bi-search me-1"></i>Search</button>
            <a href="{{ route('customers.index') }}" class="btn btn-outline-gold btn-sm"><i class="bi bi-x-lg"></i></a>
        </div>
    </form>
</div>

<!-- Customers Table -->
<div class="card-dark" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Rentals</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td><strong>{{ $customer->name }}</strong></td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $customer->address }}</td>
                        <td><span class="badge-status badge-ongoing">{{ $customer->rentals_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-gold" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-gold" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="border: 1px solid #EF4444; color: #EF4444; border-radius: 8px;" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color: var(--text-secondary);">
                            <i class="bi bi-people" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            No customers found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $customers->appends(request()->query())->links() }}
</div>
@endsection
