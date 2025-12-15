<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('quote_text', 1000);
            $table->string('quote_author')->nullable();
            $table->string('category')->nullable();
            $table->text('personal_note')->nullable();
            $table->string('api_quote_id')->nullable();
            $table->string('quote_hash', 64); // SHA256 hash of quote_text
            $table->timestamps();

            // Create unique constraint on user_id and quote_hash instead
            $table->unique(['user_id', 'quote_hash']);

            // Add index for faster lookups
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
