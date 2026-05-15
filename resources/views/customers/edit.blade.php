@extends('layouts.app')
@section('title', 'Edit Customer')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-pencil-square me-2" style="color: var(--accent);"></i>Edit Customer</h4>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark" style="padding: 1.5rem;">
    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-dark">Full Name *</label>
                <input type="text" name="name" class="form-control form-control-dark" value="{{ old('name', $customer->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Email Address *</label>
                <input type="email" name="email" class="form-control form-control-dark" value="{{ old('email', $customer->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Phone Number *</label>
                <input type="text" name="phone" class="form-control form-control-dark" value="{{ old('phone', $customer->phone) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Address *</label>
                <textarea name="address" class="form-control form-control-dark" rows="1" required>{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-1"></i>Update Customer</button>
            </div>
        </div>
    </form>
</div>
@endsection
