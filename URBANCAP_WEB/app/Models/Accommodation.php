<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'area_id',
    'name',
    'slug',
    'type',
    'star_rating',
    'address',
    'price_range_label',
    'image_path',
    'is_wheelchair_accessible',
    'accessibility_notes',
    'latitude',
    'longitude',
])]
class Accommodation extends Model
{
    protected function casts(): array
    {
        return [
            'star_rating' => 'integer',
            'is_wheelchair_accessible' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function otaLinks(): HasMany
    {
        return $this->hasMany(AccommodationOtaLink::class);
    }
}
