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
         Schema::create('media', function (Blueprint $table) {
            $table->id();
            // Change to nullable — uploads happen before article exists:
            $table->foreignId('article_id')->nullable()->constrained('articles')->onDelete('cascade');
            $table->unsignedInteger('position')->default(0);

            $table->enum('type', ['image', 'video', 'audio']);

            // public	storage/app/public/ (served via symlink)
            // local	storage/app/ (private, not web-accessible)
            // s3	AWS S3 bucket
            // r2	Cloudflare R2

            $table->string('disk', 50)->default('public');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->string('alt_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
