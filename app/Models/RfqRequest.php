<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfqRequest extends Model
{
    protected $guarded = [];
    protected $casts = ['items' => 'array'];
}
