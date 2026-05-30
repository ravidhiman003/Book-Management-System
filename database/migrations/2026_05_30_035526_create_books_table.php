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
        Schema::create('books', function (Blueprint $table) {
            $table->id();                              // Auto increment ID
            $table->string('title');                   // Book ka naam
            $table->string('author');                  // Likhne wale ka naam
            $table->string('cover_image')->nullable(); // Cover image (optional)
            $table->decimal('price', 10, 2);           // Price jaise 299.99
            $table->date('published_date');            // Publish ki date
            $table->boolean('_deleted')->default(0);   // 0=active, 1=deleted (soft delete)
            $table->timestamps();                      // created_at aur updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
