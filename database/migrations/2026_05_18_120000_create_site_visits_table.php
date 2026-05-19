<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            $table->string('device_type', 20);
            $table->timestamp('visited_at');
            $table->string('session_id', 120)->nullable();
            $table->index(['visited_at', 'device_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
