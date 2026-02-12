<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->string('url', 2048);
            $table->string('url_hash', 64)->nullable(); // for unique constraint (MySQL key length limit)
            $table->text('description')->nullable();
            $table->string('author')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->json('raw_data')->nullable();
            $table->timestamps();

            $table->unique(['source_id', 'url_hash']);
            $table->index(['published_at', 'source_id']);
            $table->index('author');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
