@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Deals</h2>
    <a href="{{ route('sales.deals.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Deal
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Value</th>
                        <th>Stage</th>
                        <th>Probability</th>
                        <th>Expected Close</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deals as $deal)
                    <tr>
                        <td>{{ $deal->title }}</td>
                        <td>${{ number_format($deal->value, 2) }}</td>
                        <td>
                            <span class="badge bg-info">{{ ucfirst($deal->stage) }}</span>
                        </td>
                        <td>{{ $deal->probability }}%</td>
                        <td>{{ $deal->expected_close_date ? $deal->expected_close_date->format('Y-m-d') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('sales.deals.show', $deal) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('sales.deals.edit', $deal) }}" class="btn btn-sm btn-warning">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No deals found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $deals->links() }}
    </div>
</div>
@endsection