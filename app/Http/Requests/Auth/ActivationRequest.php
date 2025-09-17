<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ActivationRequest extends FormRequest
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

        $user = Auth::user();

        $rules = [
            'fname' => 'required|string|max:60',
            'lname' => 'required|string|max:60',
            'workplace.id' => 'required',
            'designation' => 'required|string|max:255',
            'sex.value' => 'required',
            'cnum' => 'required|regex:/^\d{11,12}$/',
            'avatar' => [
                'nullable',
                'image',
                'max:5120'
            ],
        ];


        if ($user->role->name === 'University Coordinator') {
            $rules['school.id'] = 'required';
            $rules['workplace.id'] = 'nullable';
        } else {
            $rules['school.id'] = 'nullable';
            $rules['workplace.id'] = 'required';
        }

        return $rules;
    }
    public function messages()
    {
        return [
            'workplace.id.required' => 'The workplace is required.',
            'school.id.required' => 'The school is required.',
            'sex.value.required' => 'The sex is required.',
            'cnum.required' => 'The contact number is required.',
            'cnum.string' => 'The contact number must be a string.',
            'cnum.regex' => 'The contact number must be 11 to 12 digits only.',
        ];
    }
}
