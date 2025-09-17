<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchoolCampusCoursesRequest extends FormRequest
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
        $rules = [];

        if ($this->input('typeRequest') === 'status') {
            $rules['data.is_active'] = 'required|boolean';
        }

        // if ($this->input('typeRequest') === 'update' && $this->input('tab') === 0) {
        //     $rules['id']        = 'nullable';
        //     $rules['course.id'] = 'required|exists:list_courses,id';
        //     $rules['years']     = 'required|integer|min:1|max:10';
        //     $rules['type']      = 'required|string|max:50';
        // }


        if (($this->input('typeRequest') === 'create' || $this->input('typeRequest') === 'update') && $this->input('tab') === 0) {
            $rules['id'] = 'nullable';
            $rules['course.id'] = [
                'required',
                Rule::unique('school_campus_courses', 'course_id')
                    ->ignore($this->route('id'))
                    ->where(function ($query) {
                        $query->where('campus_id', $this->user()->campus->school->id);
                        $query->where('is_delete', false);
                    }),
            ];
            $rules['years']     = 'required|integer|min:1|max:10';
            $rules['type']      = 'required|string|max:50';
        }

        if (($this->input('typeRequest') === 'create' || $this->input('typeRequest') === 'update') && $this->input('tab') === 2) {
            $rules['id'] = 'nullable';
            $rules['grade'] = [
                'required',
                'string',

            ];
            $rules['uLimit']      = 'required|integer|min:1|max:100';
            $rules['lLimit']      = 'required|integer|min:1|max:100';
            $rules['failed']     = 'required|boolean';
            $rules['incomplete']     = 'required|boolean';
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'course.id' => 'course',
            'uLimit' => 'upper limit',
            'lLimit' => 'lower limit'
        ];
    }
}
