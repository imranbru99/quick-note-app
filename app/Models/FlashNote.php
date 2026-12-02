<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashNote extends Model
{
    protected $table = 'flash_notes';

    protected $fillable = ['line', 'body', 'device', 'scratch'];

    protected $casts = ['scratch' => 'boolean'];
}
