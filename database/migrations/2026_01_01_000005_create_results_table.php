<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('term'); // "Term 1", "Term 2", "Term 3"
            $table->year('academic_year'); // 2026
            $table->decimal('class_score', 5, 2)->nullable(); 
            $table->decimal('exam_score', 5, 2)->nullable(); 
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('grade', 2)->nullable(); // A1, B2, etc.
            $table->integer('position')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('published')->default(false);
            $table->timestamps();

            // Prevents entering the exact same subject/term twice for a student
            $table->unique(['student_id', 'subject_id', 'term', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};