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
        Schema::table('api_logs', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('api_logs', 'method')) {
                $table->string('method', 10)->default('GET')->after('endpoint');
            }
            if (!Schema::hasColumn('api_logs', 'request_data')) {
                $table->json('request_data')->nullable()->after('response_time');
            }
            if (!Schema::hasColumn('api_logs', 'response_data')) {
                $table->json('response_data')->nullable()->after('request_data');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_logs', function (Blueprint $table) {
            $table->dropColumn(['method', 'request_data', 'response_data']);
        });
    }
};