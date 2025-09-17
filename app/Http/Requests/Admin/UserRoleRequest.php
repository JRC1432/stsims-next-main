<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class UserRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (Auth::user()?->role_id !== 1) {

            throw ValidationException::withMessages([
                'authorization' => ['Only admins are allowed to perform this action.']
            ]);
        }


        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60', Rule::unique('user_roles')->ignore($this->route('role'))],
            'description' => 'required|string|max:255',
            'color' => [
                'required',
                'string',
                'max:7',
                Rule::unique('user_roles', 'color')->ignore($this->route('role')),
            ],
        ];
    }
}
