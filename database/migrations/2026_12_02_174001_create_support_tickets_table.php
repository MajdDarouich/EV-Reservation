<?php

use App\Models\ChargingSession;
use App\Models\Charger;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Station::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Charger::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(ChargingSession::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category');
            $table->text('description');
            $table->string('status')->default('Open');
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['station_id', 'status']);
            $table->index(['assigned_to', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
