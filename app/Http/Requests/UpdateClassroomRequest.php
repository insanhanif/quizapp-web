<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClassroomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $classroom = $this->route('classroom');

        return [
            'name'          => 'required|string|max:100|unique:classrooms,name,' . $classroom->id,
            'academic_year' => 'required|string|max:20',
        ];
    }
}