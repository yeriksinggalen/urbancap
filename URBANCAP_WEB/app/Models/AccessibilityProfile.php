<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'destination_id',
    'wheelchair_ramp',
    'accessible_toilet',
    'tactile_paving',
    'elevator_access',
    'audio_guide',
    'braille_info',
    'accessibility_notes',
])]
class AccessibilityProfile extends Model
{
    protected function casts(): array
    {
        return [
            'wheelchair_ramp' => 'boolean',
            'accessible_toilet' => 'boolean',
            'tactile_paving' => 'boolean',
            'elevator_access' => 'boolean',
            'audio_guide' => 'boolean',
            'braille_info' => 'boolean',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
