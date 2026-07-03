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
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
             $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            // Identitas Pelabuhan
            $table->string('port_name',150);
            $table->string('port_code',20)->unique();

            // Lokasi
            $table->string('city',100)->nullable();
            $table->decimal('latitude',10,7)->nullable();
            $table->decimal('longitude',10,7)->nullable();

            // Informasi Operasional
            $table->bigInteger('capacity')->nullable();
            $table->unsignedTinyInteger('congestion_level')->default(0);

            $table->enum('status',[
                'Open',
                'Limited',
                'Congested',
                'Closed'
            ])->default('Open');

            $table->text('description')->nullable();
              // API Source
            $table->string('source',150)->nullable();
            $table->timestamps();
            // Index
            $table->index('country_id','idx_port_country');
            $table->index('status','idx_port_status');
            $table->index('city','idx_port_city');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ports');
    }
};
