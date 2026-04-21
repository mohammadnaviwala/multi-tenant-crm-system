@extends('layouts.sales')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Create New Activity</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('sales.activities.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="type" class="form-label">Activity Type</label>
                <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                    <option value="">Select Type</option>
                    <option value="call" {{ old('type') == 'call' ? 'selected' : '' }}>Call</option>
                    <option value="email" {{ old('type') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="meeting" {{ old('type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                    <option value="task" {{ old('type') == 'task' ? 'selected' : '' }}>Task</option>
                    <option value="note" {{ old('type') == 'note' ? 'selected' : '' }}>Note</option>
                    <option value="follow_up" {{ old('type') == 'follow_up' ? 'selected' : '' }}>Follow Up</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                       id="subject" name="subject" value="{{ old('subject') }}" required>
                @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date & Time</label>
                <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" 
                       id="due_date" name="due_date" value="{{ old('due_date') }}" required>
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="lead_id" class="form-label">Related Lead (Optional)</label>
                <select class="form-control" id="lead_id" name="lead_id">
                    <option value="">Select Lead</option>
                    @foreach($leads as $lead)
                        <option value="{{ $lead->id }}" {{ old('lead_id') == $lead->id ? 'selected' : '' }}>
                            {{ $lead->name }} - {{ $lead->email }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="deal_id" class="form-label">Related Deal (Optional)</label>
                <select class="form-control" id="deal_id" name="deal_id">
                    <option value="">Select Deal</option>
                    @foreach($deals as $deal)
                        <option value="{{ $deal->id }}" {{ old('deal_id') == $deal->id ? 'selected' : '' }}>
                            {{ $deal->title }} - ${{ number_format($deal->value, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="contact_id" class="form-label">Related Contact (Optional)</label>
                <select class="form-control" id="contact_id" name="contact_id">
                    <option value="">Select Contact</option>
                    @foreach($contacts as $contact)
                        <option value="{{ $contact->id }}" {{ old('contact_id') == $contact->id ? 'selected' : '' }}>
                            {{ $contact->first_name }} {{ $contact->last_name }} - {{ $contact->email }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Create Activity</button>
            <a href="{{ route('sales.activities.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection