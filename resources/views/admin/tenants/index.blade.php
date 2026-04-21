@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tenants Management</h2>
    <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Tenant
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Subdomain</th>
                        <th>Email</th>
                        <th>Users</th>
                        <th>Leads</th>
                        <th>Deals</th>
                        <th>Status</th>
                        <th>Subscription Ends</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                    <tr>
                        <td>{{ $tenant->id }}</td>
                        <td>{{ $tenant->name }}</td>
                        <td>{{ $tenant->subdomain }}</td>
                        <td>{{ $tenant->email }}</td>
                        <td>{{ $tenant->users_count }}</td>
                        <td>{{ $tenant->leads_count }}</td>
                        <td>{{ $tenant->deals_count }}</td>
                        <td>
                            @if($tenant->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $tenant->subscription_ends_at ? $tenant->subscription_ends_at->format('Y-m-d') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.tenants.toggle-status', $tenant) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info">
                                    <i class="fas fa-toggle-{{ $tenant->is_active ? 'off' : 'on' }}"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $tenants->links() }}
    </div>
</div>
@endsection