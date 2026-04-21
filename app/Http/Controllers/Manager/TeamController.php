<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $teams = Team::with('manager', 'members')
                    ->where('tenant_id', $tenant_id)
                    ->get();
        
        $available_members = User::where('tenant_id', $tenant_id)
                                 ->where('role_id', function($query) {
                                     $query->select('id')
                                           ->from('roles')
                                           ->whereIn('slug', ['sales']);
                                 })
                                 ->get();
        
        return view('manager.team.index', compact('teams', 'available_members'));
    }

    public function create()
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $users = User::where('tenant_id', $tenant_id)
                     ->where('role_id', function($query) {
                         $query->select('id')
                               ->from('roles')
                               ->whereIn('slug', ['sales']);
                     })
                     ->get();
        
        return view('manager.team.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'required|exists:users,id',
            'members' => 'array',
            'members.*' => 'exists:users,id',
        ]);
        
        $tenant_id = auth()->user()->tenant_id;
        
        $team = Team::create([
            'name' => $request->name,
            'description' => $request->description,
            'manager_id' => $request->manager_id,
            'tenant_id' => $tenant_id,
        ]);
        
        if ($request->has('members')) {
            $team->members()->sync($request->members);
        }
        
        return redirect()->route('manager.team.index')
                        ->with('success', 'Team created successfully');
    }

    public function edit(Team $team)
    {
        $tenant_id = auth()->user()->tenant_id;
        
        $users = User::where('tenant_id', $tenant_id)
                     ->where('role_id', function($query) {
                         $query->select('id')
                               ->from('roles')
                               ->whereIn('slug', ['sales']);
                     })
                     ->get();
        
        $team_members = $team->members->pluck('id')->toArray();
        
        return view('manager.team.edit', compact('team', 'users', 'team_members'));
    }

    public function update(Request $request, Team $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'required|exists:users,id',
            'members' => 'array',
            'members.*' => 'exists:users,id',
        ]);
        
        $team->update([
            'name' => $request->name,
            'description' => $request->description,
            'manager_id' => $request->manager_id,
        ]);
        
        if ($request->has('members')) {
            $team->members()->sync($request->members);
        }
        
        return redirect()->route('manager.team.index')
                        ->with('success', 'Team updated successfully');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        
        return redirect()->route('manager.team.index')
                        ->with('success', 'Team deleted successfully');
    }
}