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
        Schema::create('economies', function (Blueprint $table) {
            $table->id();
            $table->string('country_code');
            $table->integer('year');
            $table->decimal('gdp', 24, 2)->nullable();
            $table->decimal('inflation', 8, 4)->nullable();
            $table->bigInteger('population')->nullable();
            $table->decimal('exports', 24, 2)->nullable();
            $table->decimal('imports', 24, 2)->nullable();
            $table->timestamps();
            
            $table->unique(['country_code', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('economies');
    }
};
