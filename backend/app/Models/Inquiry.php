<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'type',
        'subject',
        'message',
        'items_json',
        'status',
    ];

    protected $casts = [
        'items_json' => 'array',
    ];
}
