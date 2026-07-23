<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'academic_year',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_classes');
    }
}
