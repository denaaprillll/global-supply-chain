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
        Schema::create('risk_weights', function (Blueprint $table) {
            $table->id();
            $table->string('factor_name',100)->unique();
            $table->string('factor_code',50)->unique();
            $table->decimal('weight',5,2)
                  ->default(0.00)
                  ->comment('Persentase bobot');
            $table->decimal('max_score',5,2)
                  ->default(100);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('factor_name');
            $table->index('factor_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_weights');
    }
};
