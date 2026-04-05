<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'make',
        'model',
        'year',
        'license_plate',
        'daily_rate',
        'is_available',
        'image_path',
        'description',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
