<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('employment_type', 20)->default('full_time');
            $table->string('location')->nullable();
            $table->string('experience')->nullable();
            $table->longText('description')->nullable();
            $table->date('show_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('translations')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_opening_id')->nullable()->constrained()->nullOnDelete();
            $table->string('position');
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('qualification')->nullable();
            $table->string('experience')->nullable();
            $table->text('message')->nullable();
            $table->string('resume')->nullable()->comment('Path on the private "local" disk');
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_openings');
    }
};
