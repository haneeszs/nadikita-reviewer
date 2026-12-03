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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            //$table->timestamps();
            $table->string('actor_id');     // e.g., REV-01 or MGT-02
            $table->string('actor_role');   // Third-Party Reviewer / Management
            $table->string('action');       // CREATED, UPDATED_RULE, CLOSED_ALERT
            $table->string('target_record');// e.g., ALT-2026-001
            $table->text('details');
            $table->timestamp('logged_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
