<?php

namespace App\Http\Requests\Auth;

use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class ChangePasswordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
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
            'current' => ['required', 'string'],
            'new'     => ['required', 'string', Password::min(8)->mixedCase()->numbers()],
            'confirm' => ['required', 'same:new'],
        ];
    }


    public function withValidator($validator)
    {

        $validator->after(function ($validator) {
            if (! Hash::check($this->input('current'), $this->user()->password)) {
                $validator->errors()->add('current', 'The current password is incorrect.');
            }
        });
    }
}
