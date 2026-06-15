<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->role === UserRole::Admin;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->route('agent'))],
            'password' => 'nullable|min:8',
            'role' => ['required', new Enum(UserRole::class)],
            'department_ids' => 'required|array',
            'department_ids.*' => 'exists:departments,id',
        ];
    }
}
