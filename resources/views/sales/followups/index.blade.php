@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Follow-ups</h2>
    <a href="{{ route('sales.followups.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Schedule Follow-up
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Lead</th>
                        <th>Follow-up Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followups as $followup)
                    <tr>
                        <td>{{ $followup->lead->name ?? 'N/A' }}</td>
                        <td>{{ $followup->followup_date->format('Y-m-d') }} at {{ $followup->followup_time->format('H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $followup->priority === 'high' ? 'danger' : ($followup->priority === 'medium' ? 'warning' : 'info') }}">
                                {{ ucfirst($followup->priority) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $followup->status === 'completed' ? 'success' : 'warning' }}">
                                {{ ucfirst($followup->status) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($followup->notes, 50) }}</td>
                        <td>
                            <a href="{{ route('sales.followups.edit', $followup) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if($followup->status !== 'completed')
                            <form action="{{ route('sales.followups.complete', $followup) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Complete</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No follow-ups found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $followups->links() }}
    </div>
</div>
@endsection