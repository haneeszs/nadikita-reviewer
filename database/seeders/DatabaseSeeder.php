<?php

namespace Database\Seeders;

use App\Models\DetectionRule;
use App\Models\WelfareAlert;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cryRule = DetectionRule::create([
            'rule_code' => 'RULE_CRY_30',
            'rule_name' => 'Continuous Crying Duration',
            'threshold_value' => 30,
            'threshold_unit' => 'minutes',
            'default_risk_level' => 'high',
        ]);

        $repeatRule = DetectionRule::create([
            'rule_code' => 'RULE_REPEAT_7D',
            'rule_name' => 'Repeated Concerns (Same Child)',
            'threshold_value' => 3,
            'threshold_unit' => 'incidents / 7 days',
            'default_risk_level' => 'moderate',
        ]);

        DetectionRule::create([
            'rule_code' => 'RULE_MINOR_DISTRESS',
            'rule_name' => 'Brief Distress Episode',
            'threshold_value' => 10,
            'threshold_unit' => 'minutes',
            'default_risk_level' => 'low',
        ]);

        WelfareAlert::create([
            'alert_code' => 'ALT-2026-001',
            'child_id' => 'CHD-004',
            'staff_id' => 'STF-002',
            'detection_rule_id' => $cryRule->id,
            'risk_level' => 'high',
            'supporting_data' => 'Sustained distress logged for 35 minutes without staff intervention.',
            'recording_ref' => 'VAULT-AUD-20261201-01.wav',
            'review_status' => 'unreviewed',
            'incident_occurred_at' => now()->subHours(2),
        ]);

        WelfareAlert::create([
            'alert_code' => 'ALT-2026-002',
            'child_id' => 'CHD-011',
            'staff_id' => 'STF-001',
            'detection_rule_id' => $repeatRule->id,
            'risk_level' => 'moderate',
            'supporting_data' => '3rd recorded incident for CHD-011 within a 5-day window.',
            'recording_ref' => 'VAULT-VID-20261130-09.mp4',
            'review_status' => 'management_reviewed',
            'management_follow_up' => 'Parent contacted; child recovering from mild ear discomfort.',
            'is_false_positive' => false,
            'incident_occurred_at' => now()->subDay(),
        ]);
    }
}