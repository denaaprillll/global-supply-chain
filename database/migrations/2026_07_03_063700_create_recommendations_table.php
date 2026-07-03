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
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->foreignId('recommended_country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
            $table->text('reason')->nullable();
            $table->decimal('score',5,2)->nullable();
            $table->decimal('estimated_cost_difference',12,2)->nullable();

            $table->timestamps();
            $table->index('source_country_id','idx_rec_source');
            $table->index('recommended_country_id','idx_rec_target');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
