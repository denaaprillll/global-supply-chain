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
        Schema::create('shipping_routes', function (Blueprint $table) {
            $table->id();
             // Origin
            $table->foreignId('origin_country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('origin_port_id')
                  ->constrained('ports')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Transit (optional)
            $table->foreignId('transit_port_id')
                  ->nullable()
                  ->constrained('ports')
                  ->nullOnDelete();

            // Destination
            $table->foreignId('destination_country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('destination_port_id')
                  ->constrained('ports')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();
             // Shipping info
            $table->string('shipping_method',50); // sea, air, land
            $table->unsignedInteger('estimated_days')->nullable();

            // Status rute
            $table->enum('status',[
                'Active',
                'Delayed',
                'Blocked',
                'Suspended'
            ])->default('Active');

            // Risk & metadata
            $table->decimal('route_risk_score',5,2)->nullable();

            $table->string('source',150)->nullable();
            $table->timestamps();
            // Index (enterprise safe)
            $table->index('origin_country_id','idx_route_origin_country');
            $table->index('destination_country_id','idx_route_dest_country');
            $table->index('status','idx_route_status');

            // Prevent duplicate route
            $table->unique(
                [
                    'origin_port_id',
                    'destination_port_id',
                    'shipping_method'
                ],
                'route_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_routes');
    }
};
