<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'notes',
        'profile_image',
        'phone_country_code',
        'enable_early_warning',
        'warning_notification_type',
        'whatsapp_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enable_early_warning' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function earlyWarnings()
    {
        return $this->hasMany(EarlyWarning::class);
    }
}

