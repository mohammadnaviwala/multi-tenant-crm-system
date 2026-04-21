<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tenant_id = $user->tenant_id;
        
        $query = Deal::where('tenant_id', $tenant_id)
                    ->with('contact', 'lead', 'owner');
        
        // Filter by owner
        if (!$user->isAdmin() && !$user->isManager()) {
            $query->where('owner_id', $user->id);
        }
        
        // Filter by stage
        if ($request->has('stage')) {
            $query->where('stage', $request->stage);
        }
        
        // Search
        if ($request->has('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        
        $deals = $query->latest()->paginate($request->input('per_page', 20));
        
        return response()->json($deals);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|in:0,10,20,30,40,50,60,70,80,90,100',
            'expected_close_date' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'lead_id' => 'nullable|exists:leads,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $deal = Deal::create([
            'title' => $request->title,
            'description' => $request->description,
            'value' => $request->value,
            'stage' => $request->stage,
            'probability' => $request->probability,
            'expected_close_date' => $request->expected_close_date,
            'contact_id' => $request->contact_id,
            'lead_id' => $request->lead_id,
            'owner_id' => $request->user()->id,
            'created_by' => $request->user()->id,
            'tenant_id' => $request->user()->tenant_id,
        ]);

        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            $deal->update(['closed_date' => now()]);
        }

        return response()->json([
            'message' => 'Deal created successfully',
            'deal' => $deal->load('contact', 'lead', 'owner')
        ], 201);
    }

    public function show($id)
    {
        $deal = Deal::with('contact', 'lead', 'owner', 'activities')
                    ->findOrFail($id);
        
        $this->authorize('view', $deal);
        
        return response()->json($deal);
    }

    public function update(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);
        $this->authorize('update', $deal);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|in:0,10,20,30,40,50,60,70,80,90,100',
            'expected_close_date' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $old_stage = $deal->stage;
        $deal->update($request->all());

        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            if ($old_stage !== $request->stage) {
                $deal->update(['closed_date' => now()]);
            }
        }

        return response()->json([
            'message' => 'Deal updated successfully',
            'deal' => $deal
        ]);
    }

    public function destroy($id)
    {
        $deal = Deal::findOrFail($id);
        $this->authorize('delete', $deal);
        
        $deal->delete();
        
        return response()->json(['message' => 'Deal deleted successfully']);
    }

    public function updateStage(Request $request, $id)
    {
        $deal = Deal::findOrFail($id);
        $this->authorize('update', $deal);
        
        $validator = Validator::make($request->all(), [
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $old_stage = $deal->stage;
        $deal->update(['stage' => $request->stage]);

        if ($request->stage === 'closed_won' || $request->stage === 'closed_lost') {
            if ($old_stage !== $request->stage) {
                $deal->update(['closed_date' => now()]);
            }
        }

        return response()->json([
            'message' => 'Deal stage updated successfully',
            'deal' => $deal
        ]);
    }
}
