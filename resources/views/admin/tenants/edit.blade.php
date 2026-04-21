@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Tenant: {{ $tenant->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.tenants.update', $tenant) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Company Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $tenant->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="subdomain" class="form-label">Subdomain</label>
                <input type="text" class="form-control @error('subdomain') is-invalid @enderror" 
                       id="subdomain" name="subdomain" value="{{ old('subdomain', $tenant->subdomain) }}" required>
                <small class="text-muted">Example: mycompany (will be used as mycompany.crm.com)</small>
                @error('subdomain')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email', $tenant->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $tenant->phone) }}">
            </div>
            
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $tenant->address) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label for="subscription_ends_at" class="form-label">Subscription End Date</label>
                <input type="date" class="form-control" id="subscription_ends_at" name="subscription_ends_at" 
                       value="{{ old('subscription_ends_at', $tenant->subscription_ends_at ? $tenant->subscription_ends_at->format('Y-m-d') : '') }}">
                <small class="text-muted">Leave empty for unlimited subscription</small>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" 
                       {{ $tenant->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Active</label>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Tenant</button>
            <a href="{{ route('admin.tenants.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection