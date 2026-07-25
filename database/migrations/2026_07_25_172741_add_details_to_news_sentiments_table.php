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
        Schema::table('news_sentiments', function (Blueprint $table) {
            $table->decimal('positive_score', 5, 2)->default(0.00)->change();
            $table->decimal('negative_score', 5, 2)->default(0.00)->change();
            $table->decimal('neutral_score', 5, 2)->default(0.00)->change();
            
            $table->decimal('positive_percentage', 4, 1)->default(0.0)->after('neutral_score');
            $table->decimal('negative_percentage', 4, 1)->default(0.0)->after('positive_percentage');
            $table->decimal('neutral_percentage', 4, 1)->default(0.0)->after('negative_percentage');
            
            $table->json('positive_words')->nullable()->after('neutral_percentage');
            $table->json('negative_words')->nullable()->after('positive_words');
            $table->unsignedInteger('total_words')->default(0)->after('negative_words');
            $table->unsignedInteger('analyzed_words')->default(0)->after('total_words');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news_sentiments', function (Blueprint $table) {
            $table->dropColumn([
                'positive_percentage',
                'negative_percentage',
                'neutral_percentage',
                'positive_words',
                'negative_words',
                'total_words',
                'analyzed_words',
            ]);

            $table->unsignedTinyInteger('positive_score')->default(0)->change();
            $table->unsignedTinyInteger('negative_score')->default(0)->change();
            $table->unsignedTinyInteger('neutral_score')->default(0)->change();
        });
    }
};

