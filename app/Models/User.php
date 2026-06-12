<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'client' or 'owner'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Helper check: Is this user a Business Owner?
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Helper check: Is this user a Client?
     */
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    /**
     * Relationship: A user can own one business profile (for owners)
     */
    public function business()
    {
        return $this->hasOne(Business::class);
    }

    /**
     * Relationship: A user can make many bookings (for clients)
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }
}