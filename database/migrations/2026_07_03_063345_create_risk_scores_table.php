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
        Schema::create('risk_scores', function (Blueprint $table) {
            $table->id();
              // Negara
            $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // ===== COMPONENT SCORES =====

            // Ekonomi
            $table->decimal('economy_score',5,2)->nullable();

            // Inflasi
            $table->decimal('inflation_score',5,2)->nullable();

            // Kurs
            $table->decimal('currency_score',5,2)->nullable();

            // Cuaca
            $table->decimal('weather_score',5,2)->nullable();

            // Politik (berdasarkan news sentiment)
            $table->decimal('political_score',5,2)->nullable();

            // Pelabuhan
            $table->decimal('port_score',5,2)->nullable();

            // Supply Chain
            $table->decimal('supply_chain_score',5,2)->nullable();

            // ===== FINAL SCORE =====
            $table->decimal('total_score',5,2)->nullable();

            // Level Risiko
            $table->enum('risk_level',[
                'Low',
                'Medium',
                'High',
                'Critical'
            ])->default('Medium');

            // Insight AI / rekomendasi
            $table->text('recommendation')->nullable();

            // Timestamp kalkulasi
            $table->dateTime('calculated_at');

            $table->timestamps();
            
            $table->index('country_id','idx_risk_country');
            $table->index('calculated_at','idx_risk_time');
            $table->index('risk_level','idx_risk_level');

            // Satu negara satu skor per waktu
            $table->unique(
                ['country_id','calculated_at'],
                'risk_country_time_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_scores');
    }
};
