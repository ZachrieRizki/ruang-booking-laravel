<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'capacity',
        'hourly_rate',
        'facilities',
        'accent',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function formattedRate(): string
    {
        return 'Rp ' . number_format($this->hourly_rate, 0, ',', '.');
    }
}
