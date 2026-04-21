<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Activity;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    protected $leadService;

    public function __construct(LeadService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $tenant_id = $user->tenant_id;
        
        $query = Lead::where('tenant_id', $tenant_id)
                    ->with('assignedTo', 'createdBy');
        
        // Filter by assigned_to (if not admin/manager, show only assigned to them)
        if (!$user->isAdmin() && !$user->isManager()) {
            $query->where('assigned_to', $user->id);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by source
        if ($request->has('source')) {
            $query->where('source', $request->source);
        }
        
        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }
        
        $leads = $query->latest()->paginate($request->input('per_page', 20));
        
        return response()->json($leads);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'position' => 'nullable|string',
            'source' => 'required|in:website,referral,social_media,email,call,other',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead = $this->leadService->createLead(
            $request->all(), 
            $request->user()->id, 
            $request->user()->tenant_id
        );

        return response()->json([
            'message' => 'Lead created successfully',
            'lead' => $lead->load('assignedTo', 'createdBy')
        ], 201);
    }

    public function show($id)
    {
        $lead = Lead::with('assignedTo', 'createdBy', 'activities', 'followups')
                    ->findOrFail($id);
        
        $this->authorize('view', $lead);
        
        return response()->json($lead);
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $this->authorize('update', $lead);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'position' => 'nullable|string',
            'status' => 'required|in:new,contacted,qualified,lost,converted',
            'source' => 'required|in:website,referral,social_media,email,call,other',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead->update($request->all());

        return response()->json([
            'message' => 'Lead updated successfully',
            'lead' => $lead
        ]);
    }

    public function destroy($id)
    {
        $lead = Lead::findOrFail($id);
        $this->authorize('delete', $lead);
        
        $lead->delete();
        
        return response()->json(['message' => 'Lead deleted successfully']);
    }

    public function convertToDeal(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);
        $this->authorize('update', $lead);
        
        $deal = $this->leadService->convertToDeal($lead, $request->user()->id);
        
        return response()->json([
            'message' => 'Lead converted to deal successfully',
            'deal' => $deal
        ]);
    }
}
