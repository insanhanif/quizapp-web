<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $student->user_id,
            'password'     => 'nullable|min:8|confirmed',
            'classroom_id' => 'required|exists:classrooms,id',
            'nis'          => 'required|string|max:30|unique:students,nis,' . $student->id,
            'gender'       => 'required|in:L,P',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string',
        ];
    }
}
