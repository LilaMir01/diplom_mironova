<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->json('gallery_paths')->nullable()->after('image_path');
            $table->string('stock_mode', 20)->default('text')->after('gallery_paths');
            $table->string('stock_text', 255)->nullable()->after('stock_mode');
        });
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn(['gallery_paths', 'stock_mode', 'stock_text']);
        });
    }
};
