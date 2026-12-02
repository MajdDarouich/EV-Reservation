<?php

namespace App\Models;

use App\Enums\ChargerStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charger extends Model
{
    protected $fillable = [
        'station_id',
        'code',
        'manufacturer',
        'model',
        'current_type',
        'power_kw',
        'serial_number',
        'firmware_version',
        'status',
        'default_overstay_fee_amount',
        'default_overstay_interval_minutes',
    ];

    protected $casts = [
        'status' => ChargerStatus::class,
    ];

    public function station()
    {
        return $this->belongsTo(Station::class);
    }

    public function connectors()
    {
        return $this->hasMany(Connector::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function favoriteUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_chargers')->withTimestamps();
    }
}
