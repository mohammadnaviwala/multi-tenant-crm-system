@extends('layouts.sales')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Create New Deal</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('sales.deals.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="title" class="form-label">Deal Title *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="value" class="form-label">Deal Value *</label>
                    <input type="number" step="0.01" class="form-control @error('value') is-invalid @enderror" 
                           id="value" name="value" value="{{ old('value') }}" required>
                    @error('value')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="probability" class="form-label">Probability (%) *</label>
                    <select class="form-control @error('probability') is-invalid @enderror" id="probability" name="probability" required>
                        <option value="0" {{ old('probability') == '0' ? 'selected' : '' }}>0%</option>
                        <option value="10" {{ old('probability') == '10' ? 'selected' : '' }}>10%</option>
                        <option value="20" {{ old('probability') == '20' ? 'selected' : '' }}>20%</option>
                        <option value="30" {{ old('probability') == '30' ? 'selected' : '' }}>30%</option>
                        <option value="40" {{ old('probability') == '40' ? 'selected' : '' }}>40%</option>
                        <option value="50" {{ old('probability') == '50' ? 'selected' : '' }}>50%</option>
                        <option value="60" {{ old('probability') == '60' ? 'selected' : '' }}>60%</option>
                        <option value="70" {{ old('probability') == '70' ? 'selected' : '' }}>70%</option>
                        <option value="80" {{ old('probability') == '80' ? 'selected' : '' }}>80%</option>
                        <option value="90" {{ old('probability') == '90' ? 'selected' : '' }}>90%</option>
                        <option value="100" {{ old('probability') == '100' ? 'selected' : '' }}>100%</option>
                    </select>
                    @error('probability')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stage" class="form-label">Stage *</label>
                    <select class="form-control @error('stage') is-invalid @enderror" id="stage" name="stage" required>
                        <option value="prospecting" {{ old('stage') == 'prospecting' ? 'selected' : '' }}>Prospecting</option>
                        <option value="qualification" {{ old('stage') == 'qualification' ? 'selected' : '' }}>Qualification</option>
                        <option value="proposal" {{ old('stage') == 'proposal' ? 'selected' : '' }}>Proposal</option>
                        <option value="negotiation" {{ old('stage') == 'negotiation' ? 'selected' : '' }}>Negotiation</option>
                        <option value="closed_won" {{ old('stage') == 'closed_won' ? 'selected' : '' }}>Closed Won</option>
                        <option value="closed_lost" {{ old('stage') == 'closed_lost' ? 'selected' : '' }}>Closed Lost</option>
                    </select>
                    @error('stage')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="expected_close_date" class="form-label">Expected Close Date</label>
                    <input type="date" class="form-control" id="expected_close_date" name="expected_close_date" 
                           value="{{ old('expected_close_date') }}">
                </div>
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
            
            <button type="submit" class="btn btn-primary">Create Deal</button>
            <a href="{{ route('sales.deals.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection