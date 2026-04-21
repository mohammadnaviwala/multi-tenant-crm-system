@extends('layouts.sales')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Lead: {{ $lead->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('sales.leads.update', $lead) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ old('name', $lead->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', $lead->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $lead->phone) }}">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="company" class="form-label">Company</label>
                    <input type="text" class="form-control" id="company" name="company" value="{{ old('company', $lead->company) }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="position" class="form-label">Position</label>
                    <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $lead->position) }}">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="qualified" {{ $lead->status == 'qualified' ? 'selected' : '' }}>Qualified</option>
                        <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>Lost</option>
                        <option value="converted" {{ $lead->status == 'converted' ? 'selected' : '' }}>Converted</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="source" class="form-label">Source *</label>
                    <select class="form-control @error('source') is-invalid @enderror" id="source" name="source" required>
                        <option value="website" {{ $lead->source == 'website' ? 'selected' : '' }}>Website</option>
                        <option value="referral" {{ $lead->source == 'referral' ? 'selected' : '' }}>Referral</option>
                        <option value="social_media" {{ $lead->source == 'social_media' ? 'selected' : '' }}>Social Media</option>
                        <option value="email" {{ $lead->source == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="call" {{ $lead->source == 'call' ? 'selected' : '' }}>Call</option>
                        <option value="other" {{ $lead->source == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('source') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $lead->notes) }}</textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Lead</button>
            <a href="{{ route('sales.leads.show', $lead) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection