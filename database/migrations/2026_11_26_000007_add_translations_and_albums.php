<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', fn (Blueprint $table) => $table->json('translations')->nullable()->after('blocks'));
        Schema::table('courses', fn (Blueprint $table) => $table->json('translations')->nullable()->after('sort_order'));
        Schema::table('gallery_images', fn (Blueprint $table) => $table->string('album')->nullable()->after('alt'));
    }

    public function down(): void
    {
        Schema::table('pages', fn (Blueprint $table) => $table->dropColumn('translations'));
        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn('translations'));
        Schema::table('gallery_images', fn (Blueprint $table) => $table->dropColumn('album'));
    }
};
