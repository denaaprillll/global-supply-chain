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
        Schema::create('weather_records', function (Blueprint $table) {
            $table->id();
             // Relasi ke negara
            $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Lokasi (opsional, jika nanti ingin per kota)
            $table->string('city',100)->nullable();

            // Suhu (°C)
            $table->decimal('temperature',5,2)->nullable();

            // Curah hujan (mm)
            $table->decimal('rainfall',8,2)->nullable();

            // Kecepatan angin (m/s)
            $table->decimal('wind_speed',6,2)->nullable();

            // Kelembaban (%)
            $table->decimal('humidity',5,2)->nullable();

            // Tekanan udara (hPa)
            $table->decimal('pressure',8,2)->nullable();

            // Tingkat risiko badai (0–100)
            $table->unsignedTinyInteger('storm_risk')->nullable();
             // Kondisi cuaca
            $table->string('weather_status',100)->nullable();

            // Deskripsi cuaca
            $table->string('weather_description',255)->nullable();

            // Sumber API
            $table->string('source',150)->nullable();

            // Waktu pencatatan
            $table->dateTime('recorded_at');
            $table->timestamps();
             // Index
            $table->index('country_id', 'idx_weather_country');
            $table->index('recorded_at', 'idx_weather_recorded');

            // Hindari data ganda
            $table->unique(
                ['country_id', 'recorded_at'],
                'weather_country_recorded_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_records');
    }
};
