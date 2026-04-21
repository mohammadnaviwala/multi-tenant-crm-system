@extends('layouts.manager')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Team Performance Report</h2>
    <a href="{{ route('manager.reports') }}" class="btn btn-secondary">Back to Reports</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ $start_date instanceof \DateTime ? $start_date->format('Y-m-d') : $start_date }}">
            </div>
            <div class="col-md-4">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ $end_date instanceof \DateTime ? $end_date->format('Y-m-d') : $end_date }}">
            </div>
            <div class="col-md-4">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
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
                    @forelse($performance as $member)
                    <tr>
                        <td>{{ $member->name }}</td
                        <td>{{ $member->role->name ?? 'Sales' }}</td
                        <td>{{ $member->assigned_leads_count ?? 0 }}</td
                        <td>{{ $member->owned_deals_count ?? 0 }}</td
                        <td>${{ number_format($member->owned_deals_sum_value ?? 0, 2) }}</td
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No team members found</td
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <h5>Summary</h5>
            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6>Total Assigned Leads</h6>
                            <h3>{{ $performance->sum('assigned_leads_count') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6>Total Owned Deals</h6>
                            <h3>{{ $performance->sum('owned_deals_count') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6>Total Deals Value</h6>
                            <h3>${{ number_format($performance->sum('owned_deals_sum_value'), 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection