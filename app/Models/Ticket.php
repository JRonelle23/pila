<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'service_type',
        'status',
        'counter',
        'called_at',
    ];

    protected $casts = [
        'called_at' => 'datetime',
    ];
}
