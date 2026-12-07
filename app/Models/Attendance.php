<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendance';
    protected $fillable = ['student_id', 'date', 'status', 'recorded_by'];
    protected $casts = ['date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
}