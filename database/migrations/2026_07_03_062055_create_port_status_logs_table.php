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
        Schema::create('port_status_logs', function (Blueprint $table) {
            $table->id();
             $table->foreignId('port_id')
                  ->constrained('ports')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->enum('status',[
                'Open',
                'Limited',
                'Congested',
                'Closed'
            ]);

            // Penyebab perubahan
            $table->string('reason',255)->nullable();

            // Persentase kepadatan
            $table->unsignedTinyInteger('congestion_level')->nullable();

            // Sumber data
            $table->string('source',150)->nullable();

            // Waktu perubahan
            $table->dateTime('recorded_at');

            $table->timestamps();
             // Index
            $table->index('port_id','idx_portlog_port');
            $table->index('recorded_at','idx_portlog_time');

            // Hindari data ganda
            $table->unique(
                ['port_id','recorded_at'],
                'portlog_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('port_status_logs');
    }
};
