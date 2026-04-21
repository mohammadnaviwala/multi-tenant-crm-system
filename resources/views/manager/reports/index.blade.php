@extends('layouts.manager')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manager Reports</h1>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Leads</h5>
                <h2 class="mb-0">{{ $total_leads }}</h2>
                <small>Converted: {{ $converted_leads }} | Lost: {{ $lost_leads }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Deals</h5>
                <h2 class="mb-0">{{ $total_deals }}</h2>
                <small>Won: {{ $won_deals }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Deals Value</h5>
                <h2 class="mb-0">${{ number_format($deals_value, 2) }}</h2>
                <small>Total pipeline value</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Conversion Rate</h5>
                <h2 class="mb-0">
                    @php
                        $conversionRate = $total_leads > 0 ? round(($converted_leads / $total_leads) * 100, 2) : 0;
                    @endphp
                    {{ $conversionRate }}%
                </h2>
                <small>Leads to Deals</small>
            </div>
        </div>
    </div>
</div>

<!-- Team Performance Table -->
<div class="row">
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Team Performance</h5>
                <a href="{{ route('manager.reports.team-performance') }}" class="btn btn-sm btn-primary float-end">View Detailed Report</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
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
                            @forelse($team_members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->role->name ?? 'Sales' }}</td>
                                <td>{{ $member->assigned_leads_count ?? 0 }}</td>
                                <td>{{ $member->owned_deals_count ?? 0 }}</td>
                                <td>${{ number_format($member->owned_deals_sum_value ?? 0, 2) }}</td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No team members found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Activities by Type -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Activities by Type</h5>
            </div>
            <div class="card-body">
                <canvas id="activitiesChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">
                <h5>Weekly Activity Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Activities by Type Chart
    const activitiesCtx = document.getElementById('activitiesChart').getContext('2d');
    const activitiesLabels = {!! json_encode($activities_by_type->pluck('type')) !!};
    const activitiesData = {!! json_encode($activities_by_type->pluck('count')) !!};
    
    new Chart(activitiesCtx, {
        type: 'pie',
        data: {
            labels: activitiesLabels,
            datasets: [{
                data: activitiesData,
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
            }]
        }
    });

    // Weekly Activity Trend
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyLabels = {!! json_encode($weekly_activities->pluck('date')) !!};
    const weeklyData = {!! json_encode($weekly_activities->pluck('count')) !!};
    
    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: weeklyLabels,
            datasets: [{
                label: 'Activities',
                data: weeklyData,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush