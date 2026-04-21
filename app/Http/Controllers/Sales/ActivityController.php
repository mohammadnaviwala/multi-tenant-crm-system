<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    use AuthorizesRequests;
    
    public function index(Request $request)
    {
        $user_id = Auth::id();
        $tenant_id = Auth::user()->tenant_id;
        
        $query = Activity::where('tenant_id', $tenant_id)
                         ->where('assigned_to', $user_id)
                         ->with(['lead', 'deal', 'contact']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('date')) {
            $query->whereDate('due_date', $request->date);
        }
        
        $activities = $query->orderBy('due_date')->paginate(20);
        $statuses = ['pending', 'completed', 'cancelled'];
        $types = ['call', 'email', 'meeting', 'task', 'note', 'follow_up'];
        
        return view('sales.activities.index', compact('activities', 'statuses', 'types'));
    }

    public function create()
    {
        $tenant_id = Auth::user()->tenant_id;
        $leads = Lead::where('tenant_id', $tenant_id)
                     ->where('assigned_to', Auth::id())
                     ->get();
        $deals = Deal::where('tenant_id', $tenant_id)
                     ->where('owner_id', Auth::id())
                     ->get();
        $contacts = Contact::where('tenant_id', $tenant_id)->get();
        
        return view('sales.activities.create', compact('leads', 'deals', 'contacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:call,email,meeting,task,note,follow_up',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'lead_id' => 'nullable|exists:leads,id',
            'deal_id' => 'nullable|exists:deals,id',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);
        
        $activity = Activity::create([
            'type' => $request->type,
            'subject' => $request->subject,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'lead_id' => $request->lead_id,
            'deal_id' => $request->deal_id,
            'contact_id' => $request->contact_id,
            'assigned_to' => Auth::id(),
            'created_by' => Auth::id(),
            'tenant_id' => Auth::user()->tenant_id,
        ]);
        
        return redirect()->route('sales.activities.show', $activity)
                        ->with('success', 'Activity created successfully');
    }

    public function show(Activity $activity)
    {
        $this->authorize('view', $activity);
        
        $activity->load(['lead', 'deal', 'contact', 'assignedTo', 'createdBy']);
        
        return view('sales.activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        $this->authorize('update', $activity);
        
        $tenant_id = Auth::user()->tenant_id;
        $leads = Lead::where('tenant_id', $tenant_id)
                     ->where('assigned_to', Auth::id())
                     ->get();
        $deals = Deal::where('tenant_id', $tenant_id)
                     ->where('owner_id', Auth::id())
                     ->get();
        $contacts = Contact::where('tenant_id', $tenant_id)->get();
        
        return view('sales.activities.edit', compact('activity', 'leads', 'deals', 'contacts'));
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity);
        
        $request->validate([
            'type' => 'required|in:call,email,meeting,task,note,follow_up',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
            'lead_id' => 'nullable|exists:leads,id',
            'deal_id' => 'nullable|exists:deals,id',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);
        
        $data = $request->all();
        
        if ($request->status === 'completed' && $activity->status !== 'completed') {
            $data['completed_at'] = now();
        }
        
        $activity->update($data);
        
        return redirect()->route('sales.activities.show', $activity)
                        ->with('success', 'Activity updated successfully');
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);
        
        $activity->delete();
        
        return redirect()->route('sales.activities.index')
                        ->with('success', 'Activity deleted successfully');
    }

    public function complete(Activity $activity)
    {
        $this->authorize('update', $activity);
        
        $activity->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        
        return back()->with('success', 'Activity marked as completed');
    }
}
