<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouterOdp extends Model
{
    protected $fillable = [
        'device_code',
        'name',
        'device_type',
        'location',
        'ip_address',
        'status',
        'description',
    ];
}