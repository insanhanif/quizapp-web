<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id'   => 'required|exists:subjects,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'start_time'   => 'required|date',
            'end_time'     => 'required|date|after:start_time',
            'duration'     => 'required|integer|min:1',
            'classrooms'   => 'required|array|min:1',
            'classrooms.*' => 'exists:classrooms,id',
            'max_attempt'  => 'required|integer|min:1',
            'status'       => 'required|in:draft,aktif,nonaktif',
        ];
    }
}
