<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TroubleTicket extends Model
{
    protected $fillable = [
        'ticket_number',
        'customer_id',
        'router_odp_id',
        'subject',
        'description',
        'priority',
        'status',
        'reported_at',
        'resolved_at',
    ];

    protected $casts = [
        'reported_at' => 'date',
        'resolved_at' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function routerOdp(): BelongsTo
    {
        return $this->belongsTo(RouterOdp::class);
    }
}