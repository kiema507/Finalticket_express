<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Transaction extends Model
{
     protected $fillable = [
        'request_id',
        'transaction_id',
        'phone',
        'amount',
        'currency',
        'status',
        'moov_status',
        'message',
        'raw_response',
    ];

    protected $casts = [
        'raw_response' => 'array',
    ];
}
