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
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->longText('title');
            $table->json('author_keys');
            $table->json('author_names');
            $table->json('isbn');
            $table->json('languages');
            $table->string('ebook_access', 50);
            $table->integer('edition_count');
            $table->string('key', 100)->unique();
            $table->string('cover_xid', 60)->nullable();
            $table->integer('cover_height')->nullable();
            $table->integer('cover_width')->nullable();
            $table->year('first_publish_year');
            $table->boolean('public_scan_b');
            $table->timestamps();

            $table->index(['user_id', 'updated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
