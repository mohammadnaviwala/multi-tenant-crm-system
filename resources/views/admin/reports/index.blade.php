@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">System Reports</h1>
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
                    <small>Won: {{ $won_deals }} | Lost: {{ $lost_deals }}</small>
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

    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5>Leads by Source</h5>
                </div>
                <div class="card-body">
                    <canvas id="leadsSourceChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5>Deals by Stage</h5>
                </div>
                <div class="card-body">
                    <canvas id="dealsStageChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Leads Trend -->
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5>Monthly Leads Trend (Last 12 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyLeadsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5>Top Performing Sales Representatives</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Assigned Leads</th>
                                    <th>Owned Deals</th>
                                    <th>Deals Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($top_performers as $index => $performer)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $performer->name }}</td>
                                        <td>{{ $performer->role->name ?? 'N/A' }}</td>
                                        <td>{{ $performer->assigned_leads_count }}</td>
                                        <td>{{ $performer->owned_deals_count }}</td>
                                        <td>${{ number_format($performer->owned_deals_sum_value ?? 0, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tenants Summary -->
    <div class="row">
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5>Tenants Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tenant</th>
                                    <th>Subdomain</th>
                                    <th>Users</th>
                                    <th>Leads</th>
                                    <th>Deals</th>
                                    <th>Deals Value</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tenants as $tenant)
                                    <tr>
                                        <td>{{ $tenant->name }}</td>
                                        <td>{{ $tenant->subdomain }}</td>
                                        <td>{{ $tenant->users_count ?? 0 }}</td>
                                        <td>{{ $tenant->leads_count ?? 0 }}</td>
                                        <td>{{ $tenant->deals_count ?? 0 }}</td>
                                        <td>${{ number_format($tenant->deals_sum_value ?? 0, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $tenant->is_active ? 'success' : 'danger' }}">
                                                {{ $tenant->is_active ? 'Active' : 'Inactive' }}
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
        // Leads by Source Chart
        const leadsSourceCtx = document.getElementById('leadsSourceChart').getContext('2d');
        const leadsSourceLabels = {!! json_encode($leads_by_source->pluck('source')) !!};
        const leadsSourceData = {!! json_encode($leads_by_source->pluck('count')) !!};

        new Chart(leadsSourceCtx, {
            type: 'pie',
            data: {
                labels: leadsSourceLabels,
                datasets: [{
                    data: leadsSourceData,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                }]
            }
        });

        // Deals by Stage Chart
        const dealsStageCtx = document.getElementById('dealsStageChart').getContext('2d');
        const dealsStageLabels = {!! json_encode($deals_by_stage->pluck('stage')) !!};
        const dealsStageData = {!! json_encode($deals_by_stage->pluck('count')) !!};

        new Chart(dealsStageCtx, {
            type: 'bar',
            data: {
                labels: dealsStageLabels,
                datasets: [{
                    label: 'Number of Deals',
                    data: dealsStageData,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Monthly Leads Trend Chart
        const monthlyLeadsCtx = document.getElementById('monthlyLeadsChart').getContext('2d');
        const monthlyLabels = {!! json_encode($monthly_leads->map(function ($item) {
        return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
    })) !!};
        const monthlyData = {!! json_encode($monthly_leads->pluck('count')) !!};

        new Chart(monthlyLeadsCtx, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Leads Created',
                    data: monthlyData,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush