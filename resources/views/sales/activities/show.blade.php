@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Activity Details</h2>
    <div>
        <a href="{{ route('sales.activities.edit', $activity) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('sales.activities.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Type:</th>
                <td><span class="badge bg-secondary">{{ ucfirst($activity->type) }}</span></td>
            </tr>
            <tr>
                <th>Subject:</th>
                <td>{{ $activity->subject }}</td>
            </tr>
            <tr>
                <th>Description:</th>
                <td>{{ $activity->description ?? 'No description' }}</td>
            </tr>
            <tr>
                <th>Due Date:</th>
                <td>{{ $activity->due_date->format('Y-m-d H:i') }}</td
            </tr>
            <tr>
                <th>Status:</th>
                <td>
                    <span class="badge bg-{{ $activity->status === 'completed' ? 'success' : 'warning' }}">
                        {{ ucfirst($activity->status) }}
                    </span>
                </td
            </tr>
            @if($activity->lead)
            <tr>
                <th>Related Lead:</th>
                <td>{{ $activity->lead->name }} ({{ $activity->lead->email }})</td
            </tr>
            @endif
            @if($activity->deal)
            <tr>
                <th>Related Deal:</th>
                <td>{{ $activity->deal->title }} - ${{ number_format($activity->deal->value, 2) }}</td
            </tr>
            @endif
            @if($activity->contact)
            <tr>
                <th>Related Contact:</th>
                <td>{{ $activity->contact->first_name }} {{ $activity->contact->last_name }}</td
            </tr>
            @endif
            <tr>
                <th>Assigned To:</th>
                <td>{{ $activity->assignedTo->name ?? 'N/A' }}</td
            </tr>
            <tr>
                <th>Created By:</th>
                <td>{{ $activity->createdBy->name ?? 'N/A' }}</td
            </tr>
            <tr>
                <th>Created At:</th>
                <td>{{ $activity->created_at->format('Y-m-d H:i') }}</td
            </tr>
            <tr>
                <th>Completed At:</th>
                <td>{{ $activity->completed_at ? $activity->completed_at->format('Y-m-d H:i') : 'Not completed' }}</td
            </tr>
        </table>
    </div>
</div>
@endsection