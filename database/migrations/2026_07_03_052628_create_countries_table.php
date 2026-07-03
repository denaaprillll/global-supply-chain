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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->char('iso2',2)->unique();
            $table->char('iso3',3)->unique();
            $table->char('numeric_code',3)->nullable();

            // Lokasi
            $table->string('capital',100)->nullable();
            $table->string('region',100)->nullable();
            $table->string('subregion',100)->nullable();
            $table->decimal('latitude',10,7)->nullable();
            $table->decimal('longitude',10,7)->nullable();
            $table->decimal('area',15,2)->nullable();
            $table->bigInteger('population')->nullable();

            // Relasi Master
            $table->foreignId('currency_id')
                    ->nullable()
                    ->constrained('currencies')
                    ->nullOnDelete();

            // Informasi Negara
            $table->string('calling_code',10)->nullable();
            $table->string('internet_domain',20)->nullable();
            $table->string('timezone',100)->nullable();
            $table->string('flag_url')->nullable();
            $table->string('coat_of_arms')->nullable();
            $table->string('map_url')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            
            // Index
            $table->index('name');
            $table->index('region');
            $table->index('subregion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
