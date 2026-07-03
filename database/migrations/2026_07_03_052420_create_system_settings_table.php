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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key',100)->unique();
            $table->text('setting_value')->nullable();
            $table->string('setting_type',30)
                  ->default('string');
            $table->string('group_name',50)
                  ->default('general');
            $table->text('description')->nullable();
            $table->boolean('is_public')
                  ->default(false);
            $table->timestamps();
            $table->index('setting_key');
            $table->index('group_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
