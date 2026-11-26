<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('anchor')->nullable()->comment('HTML id, e.g. "foundation" for /courses#foundation');
            $table->string('label')->comment('Big label on the left, e.g. "6–10"');
            $table->string('label_caption')->nullable();
            $table->string('badge')->nullable();
            $table->text('description')->nullable();
            $table->json('subjects')->nullable();
            $table->json('features')->nullable();
            $table->json('plans')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->date('show_from')->nullable();
            $table->date('show_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
