<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $table = 'notifications_log';
    protected $fillable = [
        'user_id', 'channel', 'recipient', 'message', 'status', 'error', 'sent_at',
    ];
    protected $casts = ['sent_at' => 'datetime'];
}