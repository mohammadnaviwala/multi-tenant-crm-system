<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Lead;
use App\Models\Deal;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tenant_id = $user->tenant_id;
        
        $query = Activity::where('tenant_id', $tenant_id)
                        ->with(['lead', 'deal', 'contact', 'assignedTo']);
        
        // Filter by assigned_to
        if (!$user->isAdmin() && !$user->isManager()) {
            $query->where('assigned_to', $user->id);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        // Filter by date range
        if ($request->has('from_date')) {
            $query->whereDate('due_date', '>=', $request->from_date);
        }
        
        if ($request->has('to_date')) {
            $query->whereDate('due_date', '<=', $request->to_date);
        }
        
        $activities = $query->orderBy('due_date')->paginate($request->input('per_page', 20));
        
        return response()->json($activities);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:call,email,meeting,task,note,follow_up',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'lead_id' => 'nullable|exists:leads,id',
            'deal_id' => 'nullable|exists:deals,id',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $activity = Activity::create([
            'type' => $request->type,
            'subject' => $request->subject,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'status' => 'pending',
            'lead_id' => $request->lead_id,
            'deal_id' => $request->deal_id,
            'contact_id' => $request->contact_id,
            'assigned_to' => $request->user()->id,
            'created_by' => $request->user()->id,
            'tenant_id' => $request->user()->tenant_id,
        ]);

        return response()->json([
            'message' => 'Activity created successfully',
            'activity' => $activity->load('lead', 'deal', 'contact', 'assignedTo')
        ], 201);
    }

    public function show($id)
    {
        $activity = Activity::with(['lead', 'deal', 'contact', 'assignedTo', 'createdBy'])
                           ->findOrFail($id);
        
        $this->authorize('view', $activity);
        
        return response()->json($activity);
    }

    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        $this->authorize('update', $activity);
        
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:call,email,meeting,task,note,follow_up',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
            'lead_id' => 'nullable|exists:leads,id',
            'deal_id' => 'nullable|exists:deals,id',
            'contact_id' => 'nullable|exists:contacts,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        
        if ($request->status === 'completed' && $activity->status !== 'completed') {
            $data['completed_at'] = now();
        }
        
        $activity->update($data);

        return response()->json([
            'message' => 'Activity updated successfully',
            'activity' => $activity
        ]);
    }

    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $this->authorize('delete', $activity);
        
        $activity->delete();
        
        return response()->json(['message' => 'Activity deleted successfully']);
    }

    public function complete($id)
    {
        $activity = Activity::findOrFail($id);
        $this->authorize('update', $activity);
        
        $activity->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Activity marked as completed',
            'activity' => $activity
        ]);
    }
}
