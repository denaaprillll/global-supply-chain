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
        Schema::create('disaster_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->nullOnDelete();

            // sumber id dari USGS
            $table->string('event_id')->unique();

            // lokasi gempa
            $table->string('place');

            // magnitudo
            $table->decimal('magnitude',4,2);

            // kedalaman (km)
            $table->decimal('depth',6,2);

            // koordinat
            $table->decimal('latitude',10,7);

            $table->decimal('longitude',10,7);

            // level tsunami
            $table->boolean('tsunami')->default(false);

            // waktu kejadian
            $table->dateTime('occurred_at');

            // sumber API
            $table->string('source')->default('USGS Earthquake API');
            $table->timestamps();
            $table->index('occurred_at');
            $table->index('country_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disaster_records');
    }
};
