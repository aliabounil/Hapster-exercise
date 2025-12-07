<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddPrerequisiteRequest extends FormRequest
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
            'prerequisite_id' => 'required|integer|exists:skills,id'
        ];
    }
    public function messages()
    {
        return [
            'prerequisite_id.required' => 'Prerequisite ID is required',
            'prerequisite_id.integer' => 'Prerequisite ID must be an integer',
            'prerequisite_id.exists' => 'prerequisite skill does not exist',
        ];
    }
}
