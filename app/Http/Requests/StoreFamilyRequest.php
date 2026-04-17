<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFamilyRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
   public function rules()
    {
        return [
            'name' => 'required',
            'surname' => 'required',
            'birthdate' => 'required|date|before:-21 years',
            'mobile' => 'required|digits:10',
            'state' => 'required',
            'city' => 'required',

            'hobbies.*' => 'nullable|string',

            'members.*.name' => 'required',
            'members.*.birthdate' => 'required|date',
            'members.*.education' => 'required',
        ];
    }
}
