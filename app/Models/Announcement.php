<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title', 'body', 'audience', 'send_sms', 'send_email',
        'is_published', 'created_by', 'published_at',
    ];

    protected $casts = [
        'send_sms' => 'boolean',
        'send_email' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author() { return $this->belongsTo(User::class, 'created_by'); }
}