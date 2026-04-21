@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Lead Details: {{ $lead->name }}</h2>
    <div>
        <a href="{{ route('sales.leads.edit', $lead) }}" class="btn btn-warning">Edit Lead</a>
        <a href="{{ route('sales.leads.index') }}" class="btn btn-secondary">Back to Leads</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5>Lead Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $lead->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $lead->email }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $lead->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Company:</th>
                        <td>{{ $lead->company ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Position:</th>
                        <td>{{ $lead->position ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $lead->status === 'converted' ? 'success' : ($lead->status === 'lost' ? 'danger' : 'primary') }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Source:</th>
                        <td>{{ ucfirst($lead->source) }}</td>
                    </tr>
                    <tr>
                        <th>Score:</th>
                        <td>{{ $lead->score }}%</td>
                    </tr>
                    <tr>
                        <th>Assigned To:</th>
                        <td>{{ $lead->assignedTo->name ?? 'Unassigned' }}</td>
                    </tr>
                    <tr>
                        <th>Created By:</th>
                        <td>{{ $lead->createdBy->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>{{ $lead->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Notes:</th>
                        <td>{{ $lead->notes ?? 'No notes' }}</td>
                    </tr>
                </table>
                
                @if($lead->status !== 'converted' && $lead->status !== 'lost')
                <form action="{{ route('sales.leads.convert-to-deal', $lead) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">Convert to Deal</button>
                </form>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                <h5>Activities</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $activity->type }}</span></td>
                                <td>{{ $activity->subject }}</td
                                <td>{{ $activity->due_date->format('Y-m-d H:i') }}</td
                                <td><span class="badge bg-{{ $activity->status === 'completed' ? 'success' : 'warning' }}">{{ $activity->status }}</span></td
                            </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No activities</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection