<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('welfare_alerts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('alert_code')->unique(); // e.g., ALT-2026-001
            $table->string('child_id');             // Anonymized: CHD-001 (No real names)
            $table->string('staff_id');             // Anonymized: STF-004
            $table->foreignId('detection_rule_id')->constrained('detection_rules');
            $table->enum('risk_level', ['low', 'moderate', 'high']);
            $table->text('supporting_data');        // e.g., "Continuous crying logged for 34 mins"
            $table->string('recording_ref');        // Immutable file hash/path (read-only)
            $table->enum('review_status', ['unreviewed', 'under_review', 'management_reviewed', 'closed'])->default('unreviewed');
            $table->text('management_follow_up')->nullable();
            $table->boolean('is_false_positive')->nullable();
            $table->timestamp('incident_occurred_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('welfare_alerts');
    }
};
