<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $user_id = Auth::id();
        $tenant_id = Auth::user()->tenant_id;
        
        $query = FollowUp::where('tenant_id', $tenant_id)
                         ->where('assigned_to', $user_id)
                         ->with('lead');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }
        
        $followups = $query->orderBy('followup_date')
                          ->orderBy('followup_time')
                          ->paginate(20);
        
        $statuses = ['scheduled', 'completed', 'cancelled'];
        $priorities = ['low', 'medium', 'high'];
        
        return view('sales.followups.index', compact('followups', 'statuses', 'priorities'));
    }

    public function create()
    {
        $tenant_id = Auth::user()->tenant_id;
        $leads = Lead::where('tenant_id', $tenant_id)
                     ->where('assigned_to', Auth::id())
                     ->where('status', '!=', 'converted')
                     ->get();
        
        return view('sales.followups.create', compact('leads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'followup_date' => 'required|date',
            'followup_time' => 'required',
            'notes' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
        ]);
        
        $followup = FollowUp::create([
            'lead_id' => $request->lead_id,
            'assigned_to' => Auth::id(),
            'followup_date' => $request->followup_date,
            'followup_time' => $request->followup_time,
            'notes' => $request->notes,
            'priority' => $request->priority,
            'status' => 'scheduled',
            'tenant_id' => Auth::user()->tenant_id,
        ]);
        
        return redirect()->route('sales.followups.index')
                        ->with('success', 'Follow-up scheduled successfully');
    }

    public function edit(FollowUp $followUp)
    {
        $this->authorize('update', $followUp);
        
        $tenant_id = Auth::user()->tenant_id;
        $leads = Lead::where('tenant_id', $tenant_id)
                     ->where('assigned_to', Auth::id())
                     ->get();
        
        return view('sales.followups.edit', compact('followUp', 'leads'));
    }

    public function update(Request $request, FollowUp $followUp)
    {
        $this->authorize('update', $followUp);
        
        $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'followup_date' => 'required|date',
            'followup_time' => 'required',
            'notes' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:scheduled,completed,cancelled',
        ]);
        
        $followUp->update($request->all());
        
        return redirect()->route('sales.followups.index')
                        ->with('success', 'Follow-up updated successfully');
    }

    public function destroy(FollowUp $followUp)
    {
        $this->authorize('delete', $followUp);
        
        $followUp->delete();
        
        return redirect()->route('sales.followups.index')
                        ->with('success', 'Follow-up deleted successfully');
    }

    public function complete(FollowUp $followUp)
    {
        $this->authorize('update', $followUp);
        
        $followUp->update(['status' => 'completed']);
        
        return back()->with('success', 'Follow-up marked as completed');
    }
}
