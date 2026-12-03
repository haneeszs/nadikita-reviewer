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
        Schema::create('detection_rules', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('rule_code')->unique(); // ex: RULE_CRY_DURATION
            $table->string('rule_name');           // ex: Extended Crying Threshold
            $table->integer('threshold_value');    // ex: 30
            $table->string('threshold_unit');      // ex: minutes, incidents_per_week
            $table->enum('default_risk_level', ['low', 'moderate', 'high']);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detection_rules');
    }
};
