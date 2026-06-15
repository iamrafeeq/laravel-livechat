<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAgentRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::with('departments')->where('role', UserRole::Agent)->latest()->paginate(20);

        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();

        return view('admin.agents.create', compact('departments'));
    }

    public function store(StoreAgentRequest $request)
    {
        $data = $request->validated();

        //     'role'           => ['required', new Enum(UserRole::class)],
        //     'department_ids' => 'required|array',
        //     'department_ids.*' => 'exists:departments,id',
        // ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => UserRole::from($data['role']),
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

    public function update(StoreAgentRequest $request, User $agent)
    {
        $data = $request->validated();

        $agent->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => UserRole::from($data['role']),
            ...($data['password'] ? ['password' => Hash::make($data['password'])] : []),
        ]);

        // after this code gen by Ai cluade

        $agent->departments()->sync($data['department_ids']);

        return redirect()->route('admin.agents.index')->with('success', 'Agent updated successfully.');
    }

    public function destroy(User $agent)
    {
        $agent->departments()->detach();
        $agent->delete();

        return redirect()->route('admin.agents.index')->with('success', 'Agent deleted.');
    }
}
