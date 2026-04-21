<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Contact;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $user_id = Auth::id();
        $tenant_id = Auth::user()->tenant_id;
        
        $query = Deal::where('tenant_id', $tenant_id)
                     ->where('owner_id', $user_id)
                     ->with('contact', 'lead');
        
        if ($request->has('stage')) {
            $query->where('stage', $request->stage);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }
        
        $deals = $query->latest()->paginate(20);
        $stages = ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'];
        
        return view('sales.deals.index', compact('deals', 'stages'));
    }

    public function create()
    {
        $tenant_id = Auth::user()->tenant_id;
        $contacts = Contact::where('tenant_id', $tenant_id)->get();
        
        return view('sales.deals.create', compact('contacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|in:0,10,20,30,40,50,60,70,80,90,100',
            'expected_close_date' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'lead_id' => 'nullable|exists:leads,id',
        ]);
        
        $deal = Deal::create([
            'title' => $request->title,
            'description' => $request->description,
            'value' => $request->value,
            'stage' => $request->stage,
            'probability' => $request->probability,
            'expected_close_date' => $request->expected_close_date,
            'contact_id' => $request->contact_id,
            'lead_id' => $request->lead_id,
            'owner_id' => Auth::id(),
            'created_by' => Auth::id(),
            'tenant_id' => Auth::user()->tenant_id,
        ]);
        
        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            $deal->update(['closed_date' => now()]);
        }
        
        return redirect()->route('sales.deals.show', $deal)
                        ->with('success', 'Deal created successfully');
    }

    public function show(Deal $deal)
    {
        $this->authorize('view', $deal);
        
        $deal->load('contact', 'lead', 'owner', 'activities');
        
        $activities = Activity::where('deal_id', $deal->id)
                              ->with('assignedTo')
                              ->latest()
                              ->get();
        
        return view('sales.deals.show', compact('deal', 'activities'));
    }

    public function edit(Deal $deal)
    {
        $this->authorize('update', $deal);
        
        $tenant_id = Auth::user()->tenant_id;
        $contacts = Contact::where('tenant_id', $tenant_id)->get();
        
        return view('sales.deals.edit', compact('deal', 'contacts'));
    }

    public function update(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|in:0,10,20,30,40,50,60,70,80,90,100',
            'expected_close_date' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);
        
        $old_stage = $deal->stage;
        $deal->update($request->all());
        
        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            if ($old_stage !== $request->stage) {
                $deal->update(['closed_date' => now()]);
            }
        }
        
        return redirect()->route('sales.deals.show', $deal)
                        ->with('success', 'Deal updated successfully');
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);
        
        $deal->delete();
        
        return redirect()->route('sales.deals.index')
                        ->with('success', 'Deal deleted successfully');
    }

    public function updateStage(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);
        
        $request->validate([
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
        ]);
        
        $old_stage = $deal->stage;
        $deal->update(['stage' => $request->stage]);
        
        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            if ($old_stage !== $request->stage) {
                $deal->update(['closed_date' => now()]);
            }
        }
        
        return back()->with('success', 'Deal stage updated');
    }
}
