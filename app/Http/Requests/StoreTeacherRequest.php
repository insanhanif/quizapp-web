<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:8|confirmed',

            'nip'       => 'required|string|max:30|unique:teachers,nip',
            'gender'    => 'required|in:L,P',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',

            'subjects'      => 'required|array|min:1',
            'subjects.*'    => 'exists:subjects,id',
        ];
    }
}
