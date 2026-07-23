<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $teacher = $this->route('teacher');

        return [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $teacher->user_id,
            'password'   => 'nullable|min:8|confirmed',
            'nip'        => 'required|string|max:30|unique:teachers,nip,' . $teacher->id,
            'gender'     => 'required|in:L,P',
            'phone'      => 'nullable|string|max:20',
            'address'    => 'nullable|string',
            'subjects'   => 'required|array|min:1',
            'subjects.*' => 'exists:subjects,id',
        ];
    }
}
