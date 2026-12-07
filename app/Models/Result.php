<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id', 'subject_id', 'term', 'academic_year',
        'class_score', 'exam_score', 'total_score', 'grade',
        'position', 'entered_by', 'published',
    ];

    protected $casts = [
        'published' => 'boolean',
        'class_score' => 'decimal:2',
        'exam_score' => 'decimal:2',
        'total_score' => 'decimal:2',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
}