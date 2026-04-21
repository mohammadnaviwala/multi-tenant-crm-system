@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Activities</h2>
    <a href="{{ route('sales.activities.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Activity
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Related To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($activity->type) }}</span>
                        </td>
                        <td>{{ $activity->subject }}</td>
                        <td>{{ $activity->due_date->format('Y-m-d H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $activity->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($activity->status) }}
                            </span>
                        </td>
                        <td>
                            @if($activity->lead)
                                Lead: {{ $activity->lead->name }}
                            @elseif($activity->deal)
                                Deal: {{ $activity->deal->title }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('sales.activities.show', $activity) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('sales.activities.edit', $activity) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if($activity->status !== 'completed')
                            <form action="{{ route('sales.activities.complete', $activity) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No activities found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $activities->links() }}
    </div>
</div>
@endsection