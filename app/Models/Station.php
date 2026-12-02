<?php

namespace App\Models;

use App\Enums\StationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'facilities',
        'contact_info',
        'status',
        'default_grace_period_minutes',
        'default_overstay_fee_amount',
        'default_overstay_interval_minutes',
        'price_per_kwh',
        'cancellation_window_minutes',
        'no_show_period_days',
        'avg_rating',
    ];

    public function stationWorkingHours()
    {
        return $this->hasMany(StationWorkingHour::class);
    }

    protected $casts = [
        'status' => StationStatus::class,
        'price_per_kwh' => 'decimal:2',
    ];

    public function chargers()
    {
        return $this->hasMany(Charger::class);
    }

    public function assignedUsers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function favoriteUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_stations')->withTimestamps();
    }
}
