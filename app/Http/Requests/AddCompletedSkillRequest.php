<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddCompletedSkillRequest extends FormRequest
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
            'skillId' => 'required|integer|exists:skills,id',
        ];
    }
    public function messages(): array
    {
        return [
            'skillId.required' => 'Skill ID is required',
            'skillId.integer' => 'Skill ID should be an integer',
            'skillId.exists' => 'Skill does not exist'
        ];
    }
}
