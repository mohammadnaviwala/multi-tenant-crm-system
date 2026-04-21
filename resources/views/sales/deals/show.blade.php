@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Deal Details: {{ $deal->title }}</h2>
    <div>
        <a href="{{ route('sales.deals.edit', $deal) }}" class="btn btn-warning">Edit Deal</a>
        <a href="{{ route('sales.deals.index') }}" class="btn btn-secondary">Back to Deals</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Title:</th>
                <td>{{ $deal->title }}</td>
            </tr>
            <tr>
                <th>Description:</th>
                <td>{{ $deal->description ?? 'No description' }}</td>
            </tr>
            <tr>
                <th>Value:</th>
                <td>${{ number_format($deal->value, 2) }}</td>
            </tr>
            <tr>
                <th>Stage:</th>
                <td><span class="badge bg-info">{{ ucfirst($deal->stage) }}</span></td>
            </tr>
            <tr>
                <th>Probability:</th>
                <td>{{ $deal->probability }}%</td>
            </tr>
            <tr>
                <th>Expected Close Date:</th>
                <td>{{ $deal->expected_close_date ? $deal->expected_close_date->format('Y-m-d') : 'N/A' }}</td>
            </tr>
            <tr>
                <th>Closed Date:</th>
                <td>{{ $deal->closed_date ? $deal->closed_date->format('Y-m-d') : 'N/A' }}</td>
            </tr>
            @if($deal->contact)
            <tr>
                <th>Related Contact:</th>
                <td>{{ $deal->contact->first_name }} {{ $deal->contact->last_name }} ({{ $deal->contact->email }})</td>
            </tr>
            @endif
            @if($deal->lead)
            <tr>
                <th>Converted From Lead:</th>
                <td>{{ $deal->lead->name }}</td>
            </tr>
            @endif
            <tr>
                <th>Owner:</th>
                <td>{{ $deal->owner->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Created By:</th>
                <td>{{ $deal->createdBy->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Created At:</th>
                <td>{{ $deal->created_at->format('Y-m-d H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection