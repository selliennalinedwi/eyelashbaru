<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EarlyWarning extends Model
{
    protected $fillable = [
        'customer_id',
        'booking_id',
        'warning_type',
        'status',
        'channel',
        'scheduled_time',
        'sent_time',
        'error_message',
    ];

    protected $casts = [
        'scheduled_time' => 'datetime',
        'sent_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
