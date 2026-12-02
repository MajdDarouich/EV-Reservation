<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    public const CATEGORIES = [
        'charger_problem',
        'payment_problem',
        'reservation_problem',
        'account_problem',
        'other',
    ];

    public const STATUSES = [
        'Open',
        'In Progress',
        'Resolved',
        'Closed',
    ];

    protected $attributes = [
        'status' => 'Open',
    ];

    protected $fillable = [
        'user_id',
        'station_id',
        'charger_id',
        'charging_session_id',
        'assigned_to',
        'category',
        'description',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function charger(): BelongsTo
    {
        return $this->belongsTo(Charger::class);
    }

    public function chargingSession(): BelongsTo
    {
        return $this->belongsTo(ChargingSession::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(SupportTicketReply::class)->oldest();
    }
}
