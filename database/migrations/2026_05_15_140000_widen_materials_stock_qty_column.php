<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('materials', 'stock_qty')) {
            return;
        }

        Schema::table('materials', function (Blueprint $table) {
            $table->unsignedInteger('stock_qty_new')->nullable()->after('stock_text');
        });

        DB::table('materials')->select('id', 'stock_qty')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('materials')->where('id', $row->id)->update([
                    'stock_qty_new' => $row->stock_qty,
                ]);
            }
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('stock_qty');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->renameColumn('stock_qty_new', 'stock_qty');
        });
    }

    public function down(): void
    {
        // Откат опущен: обратное сужение типа колонки может привести к потере данных.
    }
};
