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
        Schema::create('supply_chain_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_route_id')
                  ->constrained('shipping_routes')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Jenis gangguan
            $table->string('event_type',100);
            // contoh: war, port_closure, weather, strike

            // Tingkat risiko
            $table->enum('severity',[
                'low',
                'medium',
                'high',
                'critical'
            ])->default('medium');

            // Deskripsi detail
            $table->text('description')->nullable();

            // Waktu kejadian
            $table->dateTime('started_at');

            // Waktu selesai (kalau sudah selesai)
            $table->dateTime('ended_at')->nullable();
            // Status event
            $table->enum('status',[
                'active',
                'resolved'
            ])->default('active');

            // Sumber data
            $table->string('source',150)->nullable();
            $table->timestamps();
             // Index
            $table->index('shipping_route_id','idx_event_route');
            $table->index('status','idx_event_status');
            $table->index('severity','idx_event_severity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supply_chain_events');
    }
};
