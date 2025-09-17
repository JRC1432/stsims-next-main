<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
            'email' => ['required', 'string', 'email', 'max:60', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'role.id' => 'required|integer|exists:user_roles,id',
            'fname' => 'required|string|max:50',
            'lname' => 'required|string|max:50',

        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'The email field is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'The email may not be greater than 60 characters.',
            'email.unique' => 'This email is already taken.',

            'role.id.required' => 'The role is required.',
            'role.id.integer' => 'The role must be a number.',
            'role.id.exists' => 'The selected role does not exist.',
        ];
    }
}
