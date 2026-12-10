<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'area_id',
    'name',
    'slug',
    'category',
    'description',
    'address',
    'latitude',
    'longitude',
    'opening_hours',
    'ticket_info',
    'is_featured',
    'is_verified',
    'image_path',
])]
class Destination extends Model
{
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_verified' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function accessibilityProfile(): HasOne
    {
        return $this->hasOne(AccessibilityProfile::class);
    }

    public function cctvCameras(): HasMany
    {
        return $this->hasMany(CctvCamera::class);
    }

    public function transportHubs(): BelongsToMany
    {
        return $this->belongsToMany(TransportHub::class, 'destination_transport')
            ->withPivot(['distance_meters', 'estimated_minutes', 'route_notes'])
            ->withTimestamps();
    }
}
