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
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            // Mata uang asal
            $table->foreignId('base_currency_id')
                  ->constrained('currencies')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Mata uang tujuan
            $table->foreignId('target_currency_id')
                  ->constrained('currencies')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Nilai tukar utama
            $table->decimal('exchange_rate',18,6);

            // Nilai beli
            $table->decimal('buy_rate',18,6)
                  ->nullable();

            // Nilai jual
            $table->decimal('sell_rate',18,6)
                  ->nullable();

            // Perubahan dibanding record sebelumnya (%)
            $table->decimal('change_percentage',8,4)
                  ->nullable();
              // Sumber API
            $table->string('source',150)
                  ->nullable();

            // Waktu pencatatan
            $table->dateTime('recorded_at');
            $table->timestamps();
            // Index
            $table->index('recorded_at', 'idx_exchange_recorded');
            $table->index('base_currency_id', 'idx_exchange_base');
            $table->index('target_currency_id', 'idx_exchange_target');

            // Hindari data ganda
            $table->unique([
                'base_currency_id', 'target_currency_id', 'recorded_at' ],
                'exchange_rate_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
