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
        Schema::create('api_sources', function (Blueprint $table) {
            $table->id();
             $table->string('api_name',100)->unique();
            $table->string('provider',100)->nullable();
            $table->string('base_url',255);
            $table->string('endpoint',255)->nullable();
            $table->string('api_key')->nullable();
            $table->enum('method',['GET','POST','PUT','DELETE'])
                  ->default('GET');
            $table->integer('request_limit')->nullable();
            $table->integer('request_interval')->nullable()
                  ->comment('Dalam detik');
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('api_name');
            $table->index('provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_sources');
    }
};
