@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Leads</h2>
    <a href="{{ route('sales.leads.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Lead
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th>Source</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td>{{ $lead->name }}</td>
                        <td>{{ $lead->email }}</td>
                        <td>{{ $lead->phone ?? 'N/A' }}</td>
                        <td>{{ $lead->company ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $lead->status === 'converted' ? 'success' : ($lead->status === 'lost' ? 'danger' : 'primary') }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td>{{ ucfirst($lead->source) }}</td>
                        <td>{{ $lead->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('sales.leads.show', $lead) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('sales.leads.edit', $lead) }}" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No leads found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $leads->links() }}
    </div>
</div>
@endsection