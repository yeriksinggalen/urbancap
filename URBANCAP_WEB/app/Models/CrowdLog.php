<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'cctv_camera_id',
    'verified_by',
    'crowd_level',
    'traffic_status',
    'estimated_density',
    'human_count_estimate',
    'vehicle_count_estimate',
    'ai_model_used',
    'analysis_source',
    'notes',
    'decision_recommendation',
    'recorded_at',
])]
class CrowdLog extends Model
{
    protected function casts(): array
    {
        return [
            'estimated_density'     => 'integer',
            'human_count_estimate'  => 'integer',
            'vehicle_count_estimate' => 'integer',
            'recorded_at'           => 'datetime',
        ];
    }

    public function cctvCamera(): BelongsTo
    {
        return $this->belongsTo(CctvCamera::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
