<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('token')->nullable();
            $table->boolean('use_token')->default(false);
            $table->boolean('fullscreen_required')->default(false);
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->integer('duration');
            $table->boolean('random_question')->default(true);
            $table->boolean('random_option')->default(true);
            $table->boolean('show_result')->default(true);
            $table->integer('max_attempt')->default(1);
            $table->enum('status', ['draft', 'aktif', 'nonaktif'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
