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
        Schema::table('positive_words', function (Blueprint $table) {
            $table->decimal('weight', 3, 2)->default(1.0)->after('word');
            $table->string('category')->nullable()->after('weight');
        });

        Schema::table('negative_words', function (Blueprint $table) {
            $table->decimal('weight', 3, 2)->default(1.0)->after('word');
            $table->string('category')->nullable()->after('weight');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('positive_words', function (Blueprint $table) {
            $table->dropColumn(['weight', 'category']);
        });

        Schema::table('negative_words', function (Blueprint $table) {
            $table->dropColumn(['weight', 'category']);
        });
    }
};
