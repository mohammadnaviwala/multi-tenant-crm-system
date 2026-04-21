@extends('layouts.manager')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Team: {{ $team->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('manager.team.update', $team) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Team Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $team->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $team->description) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label for="manager_id" class="form-label">Team Manager</label>
                <select class="form-control @error('manager_id') is-invalid @enderror" id="manager_id" name="manager_id" required>
                    <option value="">Select Manager</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('manager_id', $team->manager_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @error('manager_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label">Team Members</label>
                <div class="row">
                    @foreach($users as $user)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" 
                                       name="members[]" value="{{ $user->id }}" 
                                       id="member_{{ $user->id }}"
                                       {{ in_array($user->id, $team_members) ? 'checked' : '' }}>
                                <label class="form-check-label" for="member_{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }})
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Team</button>
            <a href="{{ route('manager.team.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection