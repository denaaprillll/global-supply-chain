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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')
                  ->nullable()
                  ->constrained('countries')
                  ->nullOnDelete();
            // Judul berita
            $table->string('title',255);

            // Ringkasan
            $table->text('description')->nullable();

            // Isi lengkap berita
            $table->longText('content')->nullable();

            // Sumber berita
            $table->string('source',100)->nullable();

            // Penulis
            $table->string('author',100)->nullable();

            // Kategori (war, economy, politics, trade, etc)
            $table->string('category',50)->nullable();

            // Sentiment
            $table->string('sentiment',20)->nullable();
            
             // URL berita
            $table->text('url')->nullable();

            // Gambar
            $table->text('image_url')->nullable();

            // Waktu publish
            $table->dateTime('published_at');

            $table->timestamps();
            $table->index('country_id','idx_news_country');
            $table->index('category','idx_news_category');
            $table->index('published_at','idx_news_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
