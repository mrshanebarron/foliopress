<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('image');
            $table->enum('type', ['workshop', 'activation', 'community', 'research', 'reading_room', 'exhibition'])->default('workshop');
            $table->string('location')->default('Folio Press Library, Barcelona');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->integer('capacity')->nullable();
            $table->integer('registered')->default(0);
            $table->decimal('price', 8, 2)->nullable();
            $table->boolean('free')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
