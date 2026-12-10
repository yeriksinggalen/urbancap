<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'area_id',
    'name',
    'image_path',
    'address',
    'operating_hours',
    'mode_type',
    'corridor_or_line',
    'is_wheelchair_accessible',
    'accessibility_notes',
    'latitude',
    'longitude',
])]
class TransportHub extends Model
{
    protected function casts(): array
    {
        return [
            'is_wheelchair_accessible' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class, 'destination_transport')
            ->withPivot(['distance_meters', 'estimated_minutes', 'route_notes'])
            ->withTimestamps();
    }

    public function cctvCameras(): HasMany
    {
        return $this->hasMany(CctvCamera::class, 'transport_hub_id');
    }
}
