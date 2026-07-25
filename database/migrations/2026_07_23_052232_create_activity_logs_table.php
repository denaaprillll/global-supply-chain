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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('action', 100); // 'login', 'logout', 'create_user', 'update_port', etc.
            $table->string('model_type', 100)->nullable(); // 'User', 'Port', 'Article', etc.
            $table->unsignedBigInteger('model_id')->nullable(); // ID of the affected model
            $table->string('description'); // Human-readable description
            $table->json('changes')->nullable(); // Store what changed (old vs new values)
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('action', 'idx_activity_action');
            $table->index('model_type', 'idx_activity_model');
            $table->index(['user_id', 'created_at'], 'idx_activity_user_time');
            $table->index('created_at', 'idx_activity_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
