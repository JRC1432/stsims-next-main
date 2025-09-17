<?php

namespace App\Http\Requests\Scholar;

use Illuminate\Foundation\Http\FormRequest;

class ScholarRequest extends FormRequest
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
            'spas_id' => 'required',
            'fname' => 'required|string',
            'mname' => 'required|string',
            'lname' => 'required|string',
            'suffix' => 'nullable|string',
            'contact' => 'required|integer',
            'email'  => 'required|email',
            'birthdate'    => 'required|date',
            'address' => 'nullable|string',
            'sex.name'    => 'required|string',
            'sex.value'   => 'required|in:M,F',
            'barangay.name' => 'required|string',
            'barangay.code' => 'required',
            'municipality.name' => 'required|string',
            'municipality.code' => 'required',
            'province.name' => 'required|string',
            'province.code' => 'required',
            'region.name' => 'required|string',
            'region.code' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'sex.name'         => 'sex',
            'barangay.name'    => 'barangay',
            'municipality.name' => 'municipality',
            'province.name'    => 'province',
            'region.name'      => 'region',
        ];
    }
    protected function prepareForValidation()
    {

        if ($this->birthdate) {
            $this->merge([
                'birthdate' => \Carbon\Carbon::parse($this->birthdate)->format('Y-m-d'),
            ]);
        }
    }
}
