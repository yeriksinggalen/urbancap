<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['accommodation_id', 'platform_name', 'deeplink_url', 'rating_score'])]
class AccommodationOtaLink extends Model
{
    protected function casts(): array
    {
        return [
            'rating_score' => 'decimal:1',
        ];
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class);
    }
}
