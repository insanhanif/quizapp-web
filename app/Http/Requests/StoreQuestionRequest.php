<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question'       => ['required', 'string', 'min:10'],
            'score'          => ['required', 'integer', 'min:1'],
            'discussion'     => ['nullable', 'string'],
            'option_a'       => ['required', 'string'],
            'option_b'       => ['required', 'string'],
            'option_c'       => ['required', 'string'],
            'option_d'       => ['required', 'string'],
            'option_e'       => ['required', 'string'],
            'correct_answer' => ['required', 'in:A,B,C,D,E'],
        ];
    }
}
