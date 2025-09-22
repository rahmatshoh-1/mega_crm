<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
    protected $fillable = [
        'name',
        'persons_account',
        'phone',
        'message',
        'status',
    ];
}
