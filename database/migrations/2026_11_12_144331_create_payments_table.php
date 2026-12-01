<?php

use App\Models\ChargingSession;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('payments')) {
            return;
        }

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ChargingSession::class)->unique()->constrained()->cascadeOnDelete();
            $table->string('payment_method');
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('payments') && ! Schema::hasColumn('payments', 'user_id')) {
            Schema::dropIfExists('payments');
        }
    }
};
