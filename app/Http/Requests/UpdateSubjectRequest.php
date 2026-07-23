<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subject = $this->route('subject');

        return [
            'name'        => 'required|string|max:100|unique:subjects,name,' . $subject->id,
            'description' => 'nullable|string',
        ];
    }
}
