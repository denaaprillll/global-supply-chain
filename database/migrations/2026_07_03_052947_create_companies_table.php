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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            // Relasi Negara
            $table->foreignId('country_id')
                  ->constrained('countries')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            // Informasi Perusahaan
            $table->string('company_name',150);
            $table->string('company_code',50)
                  ->unique();
            $table->enum('company_type',[
                'exporter',
                'importer',
                'both'
            ]);
             // Kontak
            $table->string('email',150)
                  ->nullable();
            $table->string('phone',30)
                  ->nullable();
            $table->string('website',255)
                  ->nullable();

            // Alamat
            $table->text('address')
                  ->nullable();
            $table->string('city',100)
                  ->nullable();
            $table->string('postal_code',20)
                  ->nullable();

             // Profil Perusahaan
            $table->string('industry',100)
                  ->nullable();
            $table->string('tax_number',100)
                  ->nullable();
            $table->string('logo')
                  ->nullable();
            $table->boolean('is_verified')
                  ->default(false);
            $table->enum('status',[
                'active',
                'inactive',
                'blocked'
            ])->default('active');
            $table->timestamps();
            
             // Index
            $table->index('company_name');
            $table->index('company_type');
            $table->index('industry');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
