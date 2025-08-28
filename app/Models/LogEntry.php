<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogEntry extends Model
{
    protected $fillable = [
        'file_reference',
        'sender',
        'receiver',
        'contact_number',
        'description',
        'action_taken',
        'status',
        'remarks'
    ];
}