<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('author');
            $table->text('description');
            $table->string('image');
            $table->string('publisher')->default('Folio Press');
            $table->string('isbn')->nullable();
            $table->integer('year');
            $table->integer('pages')->nullable();
            $table->string('dimensions')->nullable();
            $table->enum('type', ['published', 'distributed'])->default('published');
            $table->enum('category', ['book', 'merchandise'])->default('book');
            $table->decimal('price_trade', 8, 2)->nullable();
            $table->decimal('price_special', 8, 2)->nullable();
            $table->boolean('has_pdf')->default(false);
            $table->boolean('featured')->default(false);
            $table->boolean('in_stock')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
