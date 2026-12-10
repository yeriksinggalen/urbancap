<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'area_id',
    'region_category',
    'destination_id',
    'transport_hub_id',
    'name',
    'jakcctv_code',
    'stream_type',
    'stream_url',
    'portal_url',
    'current_crowd_level',
    'current_traffic_status',
    'decision_recommendation',
    'is_active',
    'latitude',
    'longitude',
    'last_verified_at',
])]
class CctvCamera extends Model
{
    public const ANALYSIS_FRESHNESS_MINUTES = 45;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'last_verified_at' => 'datetime',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function transportHub(): BelongsTo
    {
        return $this->belongsTo(TransportHub::class);
    }

    public function crowdLogs(): HasMany
    {
        return $this->hasMany(CrowdLog::class)->orderByDesc('recorded_at');
    }
}
