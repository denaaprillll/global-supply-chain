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
        Schema::create('country_economies', function (Blueprint $table) {
            $table->id();
             // Relasi Negara
            $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Tahun Data
            $table->year('year');

            // GDP (USD)
            $table->decimal('gdp', 20, 2)->nullable();

            // GDP per Kapita
            $table->decimal('gdp_per_capita', 20, 2)->nullable();

            // Inflasi (%)
            $table->decimal('inflation', 8, 2)->nullable();

             // Pertumbuhan Ekonomi (%)
            $table->decimal('economic_growth', 8, 2)->nullable();

            // Tingkat Pengangguran (%)
            $table->decimal('unemployment', 8, 2)->nullable();

            // Nilai Ekspor (USD)
            $table->decimal('exports', 20, 2)->nullable();

            // Nilai Impor (USD)
            $table->decimal('imports', 20, 2)->nullable();

            // Neraca Perdagangan (USD)
            $table->decimal('trade_balance', 20, 2)->nullable();

            // Cadangan Devisa (USD)
            $table->decimal('foreign_reserves', 20, 2)->nullable();

            // Utang Pemerintah (% GDP)
            $table->decimal('government_debt', 8, 2)->nullable();

            // Sumber Data
            $table->string('source',150)->nullable();

            $table->timestamps();

            // Satu negara hanya boleh memiliki satu data untuk satu tahun
            $table->unique(['country_id','year']);
            $table->index('year');
            $table->index('country_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_economies');
    }
};
