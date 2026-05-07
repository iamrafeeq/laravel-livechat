@extends('dashboard')
@section('title', 'New Agent')
@section('page-title', 'New Agent')

@section('content')
<div class="max-w-2xl">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-slate-500 mb-5">
        <a href="{{ route('admin.agents.index') }}" class="hover:text-blue-600 transition-colors">Agents</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-slate-700 font-medium">New Agent</span>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
            <h2 class="text-base font-semibold text-slate-800">Create a new agent</h2>
            <p class="text-sm text-slate-500 mt-0.5">Fill in the details below to create a new support agent.</p>
        </div>

        <form method="POST" action="{{ route('admin.agents.store') }}" class="px-6 py-6 space-y-5">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="e.g. John Smith"
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                              @error('name') border-red-400 bg-red-50 @enderror">
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="agent@company.com"
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                              @error('email') border-red-400 bg-red-50 @enderror">
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" minlength="8"
                       placeholder="Minimum 8 characters"
                       class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors
                              @error('password') border-red-400 bg-red-50 @enderror">
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Role --}}
            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1.5">Role</label>
                <select id="role" name="role"
                        class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                    <option value="agent" {{ old('role', 'agent') === 'agent' ? 'selected' : '' }}>Agent</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Departments --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Departments
                    <span class="text-slate-400 font-normal text-xs ml-1">Select at least one</span>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($departments as $dept)
                        <label class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-200 hover:border-blue-300 hover:bg-blue-50/50 cursor-pointer transition-colors
                                      {{ in_array($dept->id, old('department_ids', [])) ? 'border-blue-400 bg-blue-50' : '' }}">
                            <input type="checkbox" name="department_ids[]" value="{{ $dept->id }}"
                                   {{ in_array($dept->id, old('department_ids', [])) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm font-medium text-slate-700">{{ $dept->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('department_ids')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Agent
                </button>
                <a href="{{ route('admin.agents.index') }}"
                   class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
