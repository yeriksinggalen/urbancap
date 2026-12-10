<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'image_path', 'hero_image_path', 'latitude', 'longitude', 'is_pilot', 'area_type'])]
class Area extends Model
{
    protected function casts(): array
    {
        return [
            'is_pilot' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }

    public function cctvCameras(): HasMany
    {
        return $this->hasMany(CctvCamera::class);
    }

    public function accommodations(): HasMany
    {
        return $this->hasMany(Accommodation::class);
    }

    public function transportHubs(): HasMany
    {
        return $this->hasMany(TransportHub::class);
    }
}
