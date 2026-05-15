@extends('layouts.app')
@section('title', 'Add New Customer')

@section('content')
<div class="page-header">
    <h4 class="page-title"><i class="bi bi-person-plus me-2" style="color: var(--accent);"></i>Add New Customer</h4>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-gold">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card-dark" style="padding: 1.5rem;">
    <form method="POST" action="{{ route('customers.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label-dark">Full Name *</label>
                <input type="text" name="name" class="form-control form-control-dark" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Email Address *</label>
                <input type="email" name="email" class="form-control form-control-dark" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Phone Number *</label>
                <input type="text" name="phone" class="form-control form-control-dark" value="{{ old('phone') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label-dark">Address *</label>
                <textarea name="address" class="form-control form-control-dark" rows="1" required>{{ old('address') }}</textarea>
            </div>
            <div class="col-12 mt-3">
                <button type="submit" class="btn btn-gold"><i class="bi bi-check-lg me-1"></i>Add Customer</button>
            </div>
        </div>
    </form>
</div>
@endsection
