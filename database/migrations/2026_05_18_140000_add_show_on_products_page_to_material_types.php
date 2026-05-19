<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_types', function (Blueprint $table) {
            $table->boolean('show_on_products_page')->default(false)->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('material_types', function (Blueprint $table) {
            $table->dropColumn('show_on_products_page');
        });
    }
};
