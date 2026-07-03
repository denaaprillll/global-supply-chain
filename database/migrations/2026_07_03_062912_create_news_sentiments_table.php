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
        Schema::create('news_sentiments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')
                  ->constrained('news')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Skor sentimen
            $table->unsignedTinyInteger('positive_score')->default(0);
            $table->unsignedTinyInteger('negative_score')->default(0);
            $table->unsignedTinyInteger('neutral_score')->default(0);

            // Hasil akhir
            $table->enum('sentiment',[
                'positive',
                'neutral',
                'negative'
            ])->default('neutral');

            // Confidence AI (0-100)
            $table->unsignedTinyInteger('confidence')->nullable();

            $table->dateTime('analyzed_at');
            $table->timestamps();
            // Index
            $table->index('news_id','idx_sent_news');
            $table->index('sentiment','idx_sent_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_sentiments');
    }
};
