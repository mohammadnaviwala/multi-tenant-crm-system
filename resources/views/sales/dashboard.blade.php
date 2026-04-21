@extends('layouts.sales')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Sales Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">My Leads</h5>
                <h2 class="mb-0">{{ $stats['total_leads'] }}</h2>
                <small>New: {{ $stats['new_leads'] }} | Qualified: {{ $stats['qualified_leads'] }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">My Deals</h5>
                <h2 class="mb-0">{{ $stats['total_deals'] }}</h2>
                <small>Won: {{ $stats['won_deals'] }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Deals Value</h5>
                <h2 class="mb-0">${{ number_format($stats['deals_value'], 2) }}</h2>
                <small>Total pipeline value</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Activities</h5>
                <h2 class="mb-0">{{ $stats['pending_activities'] }}</h2>
                <small>Pending: {{ $stats['pending_activities'] }} | Overdue: {{ $stats['overdue_activities'] }}</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Leads -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Recent Leads</h5>
                <a href="{{ route('sales.leads.index') }}" class="btn btn-sm btn-primary float-end">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_leads as $lead)
                            <tr>
                                <td>{{ $lead->name }}</td>
                                <td>{{ $lead->email }}</td>
                                <td><span class="badge bg-primary">{{ $lead->status }}</span></td>
                                <td>{{ $lead->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No leads found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Deals -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Recent Deals</h5>
                <a href="{{ route('sales.deals.index') }}" class="btn btn-sm btn-primary float-end">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Value</th>
                                <th>Stage</th>
                                <th>Close Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_deals as $deal)
                            <tr>
                                <td>{{ $deal->title }}</td>
                                <td>${{ number_format($deal->value, 2) }}</td>
                                <td><span class="badge bg-info">{{ $deal->stage }}</span></td>
                                <td>{{ $deal->expected_close_date ? $deal->expected_close_date->format('Y-m-d') : 'N/A' }}</td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No deals found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Activities -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>Today's Activities</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Due Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($today_activities as $activity)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $activity->type }}</span></td>
                                <td>{{ $activity->subject }}</td>
                                <td>{{ $activity->due_date->format('H:i') }}</td>
                                <td><span class="badge bg-warning">{{ $activity->status }}</span></td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No activities for today</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Activities -->
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5>Upcoming Activities</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcoming_activities as $activity)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $activity->type }}</span></td>
                                <td>{{ $activity->subject }}</td>
                                <td>{{ $activity->due_date->format('Y-m-d H:i') }}</td>
                                <td><span class="badge bg-warning">{{ $activity->status }}</span></td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No upcoming activities</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection