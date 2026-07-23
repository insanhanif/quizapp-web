<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuizAttemptOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_attempt_question_id',
        'question_option_id',
        'option_order',
    ];

    public function quizAttemptQuestion()
    {
        return $this->belongsTo(QuizAttemptQuestion::class);
    }

    public function option()
    {
        return $this->belongsTo(QuestionOption::class,'question_option_id');
    }
}
