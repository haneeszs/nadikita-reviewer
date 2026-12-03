<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetectionRule extends Model
{
    protected $fillable = [
        'rule_code', 'rule_name', 'threshold_value',
        'threshold_unit', 'default_risk_level', 'is_active'
    ];
}
