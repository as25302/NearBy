<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'service_provider_id',
        'service_id',
        'booking_date',
        'status',
    ];

    // 1. Link booking back to the Client (User)
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // 2. Link booking to the Service selected
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // 3. Link booking to the Staff Specialist selected
    public function provider()
    {
        return $this->belongsTo(ServiceProvider::class, 'service_provider_id');
    }
}