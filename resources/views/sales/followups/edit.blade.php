@extends('layouts.sales')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Follow-up</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('sales.followups.update', $followUp) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="lead_id" class="form-label">Select Lead</label>
                <select class="form-control @error('lead_id') is-invalid @enderror" id="lead_id" name="lead_id" required>
                    <option value="">Select Lead</option>
                    @foreach($leads as $lead)
                        <option value="{{ $lead->id }}" {{ old('lead_id', $followUp->lead_id) == $lead->id ? 'selected' : '' }}>
                            {{ $lead->name }} - {{ $lead->email }}
                        </option>
                    @endforeach
                </select>
                @error('lead_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="followup_date" class="form-label">Follow-up Date</label>
                    <input type="date" class="form-control @error('followup_date') is-invalid @enderror" 
                           id="followup_date" name="followup_date" value="{{ old('followup_date', $followUp->followup_date) }}" required>
                    @error('followup_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="followup_time" class="form-label">Follow-up Time</label>
                    <input type="time" class="form-control @error('followup_time') is-invalid @enderror" 
                           id="followup_time" name="followup_time" value="{{ old('followup_time', $followUp->followup_time) }}" required>
                    @error('followup_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="priority" class="form-label">Priority</label>
                <select class="form-control @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                    <option value="low" {{ old('priority', $followUp->priority) == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority', $followUp->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority', $followUp->priority) == 'high' ? 'selected' : '' }}>High</option>
                </select>
                @error('priority')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="scheduled" {{ old('status', $followUp->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="completed" {{ old('status', $followUp->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $followUp->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $followUp->notes) }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Follow-up</button>
            <a href="{{ route('sales.followups.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection