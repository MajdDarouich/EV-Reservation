<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('charging_sessions', function (Blueprint $table) {
            $table->timestamp('overstay_started_at')->nullable();
            $table->timestamp('car_left_at')->nullable();
            $table->string('car_left_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('charging_sessions', function (Blueprint $table) {
            $table->dropColumn(['overstay_started_at', 'car_left_at', 'car_left_by']);
        });
    }
};
