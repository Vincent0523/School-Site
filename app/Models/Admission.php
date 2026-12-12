<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'parent_name', 'child_name', 'date_of_birth', 'parent_phone', 'class_applying', 'status'
    ];
}