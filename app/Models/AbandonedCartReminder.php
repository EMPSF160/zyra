<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbandonedCartReminder extends Model
{
    protected $fillable = ['session_id', 'user_id', 'phone', 'interval_minutes', 'sent_at'];

    protected function casts(): array
    {
        return ['sent_at' => 'datetime'];
    }
}
