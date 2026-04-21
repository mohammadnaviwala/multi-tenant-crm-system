@extends('layouts.manager')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manager Dashboard</h1>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Team Members</h5>
                <h2 class="mb-0">{{ $stats['total_team_members'] }}</h2>
                <small>Active team members</small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Leads</h5>
                <h2 class="mb-0">{{ $stats['total_leads'] }}</h2>
                <small>Assigned: {{ $stats['assigned_leads'] }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Deals Value</h5>
                <h2 class="mb-0">${{ number_format($stats['deals_value'], 2) }}</h2>
                <small>Total pipeline value</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Leads by Status</h5>
            </div>
            <div class="card-body">
                <canvas id="leadsStatusChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Team Performance</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Team Member</th>
                                <th>Role</th>
                                <th>Assigned Leads</th>
                                <th>Owned Deals</th>
                                <th>Deals Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($team_performance as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->role->name ?? 'N/A' }}</td>
                                <td>{{ $member->assigned_leads_count ?? 0 }}</td>
                                <td>{{ $member->owned_deals_count ?? 0 }}</td>
                                <td>${{ number_format($member->owned_deals_sum_value ?? 0, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Recent Team Activities</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Assigned To</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_activities as $activity)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $activity->type }}</span>
                                </td>
                                <td>{{ $activity->subject }}</td>
                                <td>{{ $activity->assignedTo->name ?? 'N/A' }}</td>
                                <td>{{ $activity->due_date->format('Y-m-d H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $activity->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ $activity->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Leads by Status Chart
    const leadsStatusCtx = document.getElementById('leadsStatusChart').getContext('2d');
    const leadsStatusLabels = {!! json_encode($leads_by_status->pluck('status')) !!};
    const leadsStatusData = {!! json_encode($leads_by_status->pluck('count')) !!};
    
    new Chart(leadsStatusCtx, {
        type: 'pie',
        data: {
            labels: leadsStatusLabels,
            datasets: [{
                data: leadsStatusData,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
            }]
        }
    });
</script>
@endpush