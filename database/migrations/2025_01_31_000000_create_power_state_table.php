<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('power_state', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_on')->default(false);
            $table->timestamp('last_heartbeat_at')->nullable();
            $table->timestamps();
        });

        // Одна запись — текущее состояние
        if (DB::table('power_state')->count() === 0) {
            DB::table('power_state')->insert([
                'is_on' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('power_state');
    }
};
