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
        Schema::create('country_languages', function (Blueprint $table) {
            $table->id();
            // Foreign Key
            $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('language_id')
                  ->constrained('languages')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Bahasa utama?
            $table->boolean('is_official')->default(true);

            // Persentase pengguna bahasa
            $table->decimal('percentage',5,2)
                  ->nullable()
                  ->comment('Persentase penduduk yang menggunakan bahasa ini');
            
            $table->timestamps();
             // Mencegah data duplikat
            $table->unique(['country_id','language_id']);

            // Index
            $table->index('country_id');
            $table->index('language_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_languages');
    }
};
