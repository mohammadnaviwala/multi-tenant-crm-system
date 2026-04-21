<?php

namespace App\Http\Controllers\Sales;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Activity;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LeadController extends Controller
{
    use AuthorizesRequests;
    protected $leadService;

    public function __construct(LeadService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function index(Request $request)
    {
        $user_id = Auth::id();
        $tenant_id = Auth::user()->tenant_id;

        $query = Lead::where('tenant_id', $tenant_id)
            ->where('assigned_to', $user_id)
            ->with('createdBy');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $leads = $query->latest()->paginate(20);
        $statuses = ['new', 'contacted', 'qualified', 'lost', 'converted'];

        return view('sales.leads.index', compact('leads', 'statuses'));
    }

    public function create()
    {
        return view('sales.leads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'position' => 'nullable|string',
            'source' => 'required|in:website,referral,social_media,email,call,other',
            'notes' => 'nullable|string',
        ]);

        
        $tenant_id = Auth::user()->tenant_id;

        $lead = $this->leadService->createLead($request->all(), Auth::id(), $tenant_id);

        return redirect()->route('sales.leads.show', $lead)
            ->with('success', 'Lead created successfully');
    }

    public function show(Lead $lead)
    {
        $this->authorize('view', $lead);

        $lead->load('assignedTo', 'createdBy', 'activities', 'followups');

        $activities = Activity::where('lead_id', $lead->id)
            ->with('assignedTo')
            ->latest()
            ->get();

        return view('sales.leads.show', compact('lead', 'activities'));
    }

    public function edit(Lead $lead)
    {
        $this->authorize('update', $lead);

        return view('sales.leads.edit', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'position' => 'nullable|string',
            'status' => 'required|in:new,contacted,qualified,lost,converted',
            'source' => 'required|in:website,referral,social_media,email,call,other',
            'notes' => 'nullable|string',
        ]);

        $lead->update($request->all());

        return redirect()->route('sales.leads.show', $lead)
            ->with('success', 'Lead updated successfully');
    }

    public function destroy(Lead $lead)
    {
        $this->authorize('delete', $lead);

        $lead->delete();

        return redirect()->route('sales.leads.index')
            ->with('success', 'Lead deleted successfully');
    }

    public function convertToDeal(Lead $lead)
    {
        $this->authorize('update', $lead);

        $deal = $this->leadService->convertToDeal($lead, Auth::id());

        return redirect()->route('sales.deals.show', $deal)
            ->with('success', 'Lead converted to deal successfully');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $request->validate([
            'status' => 'required|in:new,contacted,qualified,lost,converted',
        ]);

        $lead->update(['status' => $request->status]);

        if ($request->status === 'converted') {
            $lead->update(['converted_at' => now()]);
        }

        return back()->with('success', 'Lead status updated');
    }
}
