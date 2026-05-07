<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::with('departments')->where('role', 'agent')->latest()->paginate(20);

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();

        return view('admin.agents.create', compact('departments'));
    }



    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:8',
            'role'           => 'required|in:admin,agent',
            'department_ids' => 'required|array',
            'department_ids.*' => 'exists:departments,id',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        $user->departments()->sync($data['department_ids']);

        return redirect()->route('admin.agents.index')->with('success', 'Agent created successfully.');
    }



    public function edit(User $agent)
    {
        $departments = Department::where('is_active', true)->get();
        $agent->load('departments');

        return view('admin.agents.edit', compact('agent', 'departments'));
    }

    public function update(Request $request, User $agent)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => ['required', 'email', Rule::unique('users')->ignore($agent->id)],
            'password'       => 'nullable|min:8',
            'role'           => 'required|in:admin,agent',
            'department_ids' => 'required|array',
            'department_ids.*' => 'exists:departments,id',
        ]);

        $agent->update([
            'name'  => $data['name'],
            'email' => $data['email'],
            'role'  => $data['role'],
            ...($data['password'] ? ['password' => Hash::make($data['password'])] : []),
        ]);

        // after this code gen by Ai cluade

        $agent->departments()->sync($data['department_ids']);

        return redirect()->route('admin.agents.index')->with('success', 'Agent updated successfully.');
    }

    // end 

    public function destroy(User $agent)
    {
        $agent->departments()->detach();
        $agent->delete();

        return redirect()->route('admin.agents.index')->with('success', 'Agent deleted.');
    }
}
