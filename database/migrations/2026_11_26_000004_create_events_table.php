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
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('starts_on')->index();
            $table->date('ends_on')->nullable();
            $table->string('time')->nullable();
            $table->string('location')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->json('photos')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('translations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
