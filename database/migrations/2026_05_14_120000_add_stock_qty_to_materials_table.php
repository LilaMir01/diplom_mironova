<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->unsignedSmallInteger('stock_qty')->nullable()->after('stock_text');
        });

        $rows = DB::table('materials')->select('id', 'stock_mode', 'stock_text')->get();
        foreach ($rows as $row) {
            if (($row->stock_mode ?? '') === 'on_order') {
                continue;
            }
            $text = (string) ($row->stock_text ?? '');
            if ($text !== '' && preg_match('/(\d+)/', $text, $m)) {
                $qty = min(9999, max(1, (int) $m[1]));
                DB::table('materials')->where('id', $row->id)->update([
                    'stock_qty' => $qty,
                    'stock_text' => null,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('stock_qty');
        });
    }
};
