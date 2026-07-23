<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class,'teacher_subjects');
    }

    public function questionCategories()
    {
        return $this->hasMany(QuestionCategory::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}