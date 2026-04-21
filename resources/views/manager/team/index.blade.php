@extends('layouts.manager')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Team Management</h2>
    <a href="{{ route('manager.team.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Team
    </a>
</div>

<div class="row">
    @forelse($teams as $team)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $team->name }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>Manager:</strong> {{ $team->manager->name ?? 'N/A' }}</p>
                    <p><strong>Description:</strong> {{ $team->description ?? 'No description' }}</p>
                    
                    <h6>Team Members ({{ $team->members->count() }}):</h6>
                    <ul>
                        @foreach($team->members as $member)
                            <li>{{ $member->name }} ({{ $member->email }})</li>
                        @endforeach
                    </ul>
                    
                    <div class="mt-3">
                        <a href="{{ route('manager.team.edit', $team) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('manager.team.destroy', $team) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">No teams created yet. <a href="{{ route('manager.team.create') }}">Create your first team</a></div>
        </div>
    @endforelse
</div>
@endsection