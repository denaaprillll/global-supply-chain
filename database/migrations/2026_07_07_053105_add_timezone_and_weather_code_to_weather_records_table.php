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
        Schema::table('weather_records', function (Blueprint $table) {
            $table->string('timezone', 100)
                  ->nullable()
                  ->after('city');

            $table->unsignedSmallInteger('weather_code')
                  ->nullable()
                  ->after('pressure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('weather_records', function (Blueprint $table) {
            $table->dropColumn([
                'timezone',
                'weather_code',
            ]);
        });
    }
};
