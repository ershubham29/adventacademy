<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 20)->default('notice')->index();
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('attachment')->nullable()->comment('PDF / image, e.g. a result sheet');
            $table->string('link_url')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_active')->default(true);
            $table->dateTime('published_at')->index();
            $table->date('expires_at')->nullable();
            $table->json('translations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
