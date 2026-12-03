<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WelfareAlert extends Model
{
    protected $fillable = [
        'alert_code', 'child_id', 'staff_id', 'detection_rule_id',
        'risk_level', 'supporting_data', 'recording_ref',
        'review_status', 'management_follow_up', 'is_false_positive',
        'incident_occurred_at'
    ];

    protected $casts = [
        'incident_occurred_at' => 'datetime',
        'is_false_positive' => 'boolean',
    ];

    public function rule(): BelongsTo
    {
        return $this->belongsTo(DetectionRule::class, 'detection_rule_id');
    }
}
