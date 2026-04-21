@extends('layouts.manager')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Lead Assignments</h2>
        <div>
            <form action="{{ route('manager.lead-assignments.auto-assign') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info">
                    Auto Assign Unassigned Leads
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <!-- Unassigned Leads -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h4>Unassigned Leads ({{ $unassigned_leads->total() }})</h4>
                </div>
                <div class="card-body">
                    @if($unassigned_leads->count() > 0)
                        <form id="bulkAssignForm" action="{{ route('manager.lead-assignments.bulk-assign') }}" method="POST">
                            @csrf
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Company</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($unassigned_leads as $lead)
                                        <tr>
                                            <td><input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" class="lead-checkbox"></td>
                                            <td>{{ $lead->name }}</td>
                                            <td>{{ $lead->email }}</td>
                                            <td>{{ $lead->company ?? 'N/A' }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary assign-single" 
                                                        data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}">
                                                    Assign
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="row mt-3">
                                <div class="col-md-8">
                                    <select name="user_id" class="form-control" required>
                                        <option value="">Select Sales Representative</option>
                                        @foreach($team_members as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">Bulk Assign Selected</button>
                                </div>
                            </div>
                        </form>
                        <div class="mt-3">
                            {{ $unassigned_leads->links() }}
                        </div>
                    @else
                        <div class="alert alert-success">All leads are assigned!</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Assigned Leads -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Assigned Leads ({{ $assigned_leads->total() }})</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Assigned To</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assigned_leads as $lead)
                                <tr>
                                    <td>{{ $lead->name }}</td>
                                    <td>{{ $lead->email }}</td>
                                    <td>{{ $lead->assignedTo->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $lead->status }}</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning reassign-single"
                                                data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}">
                                            Reassign
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $assigned_leads->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="assignForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Assign Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Assigning lead: <strong id="leadName"></strong></p>
                    <div class="mb-3">
                        <label>Select Sales Representative</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">Select Sales Rep</option>
                            @foreach($team_members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reassign Modal -->
<div class="modal fade" id="reassignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reassignForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reassign Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Reassigning lead: <strong id="reassignLeadName"></strong></p>
                    <div class="mb-3">
                        <label>Select New Sales Representative</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">Select Sales Rep</option>
                            @foreach($team_members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Reassign</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Select All checkbox
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function(e) {
            document.querySelectorAll('.lead-checkbox').forEach(cb => cb.checked = e.target.checked);
        });
    }

    // Single Assign modal
    document.querySelectorAll('.assign-single').forEach(btn => {
        btn.addEventListener('click', function() {
            const leadId = this.dataset.leadId;
            const leadName = this.dataset.leadName;
            document.getElementById('leadName').textContent = leadName;
            document.getElementById('assignForm').action = "{{ url('manager/lead-assignments') }}/" + leadId + "/assign";
            new bootstrap.Modal(document.getElementById('assignModal')).show();
        });
    });

    // Reassign modal
    document.querySelectorAll('.reassign-single').forEach(btn => {
        btn.addEventListener('click', function() {
            const leadId = this.dataset.leadId;
            const leadName = this.dataset.leadName;
            document.getElementById('reassignLeadName').textContent = leadName;
            document.getElementById('reassignForm').action = "{{ url('manager/lead-assignments') }}/" + leadId + "/reassign";
            new bootstrap.Modal(document.getElementById('reassignModal')).show();
        });
    });
</script>
@endpush