<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('session_key')->nullable()->unique(); // for guest preferences
            $table->json('selected_sources')->nullable(); // array of source ids
            $table->json('selected_categories')->nullable();
            $table->json('selected_authors')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'session_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
