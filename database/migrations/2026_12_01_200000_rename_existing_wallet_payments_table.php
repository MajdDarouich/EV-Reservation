<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payments') && ! Schema::hasTable('wallet_payments')) {
            Schema::rename('payments', 'wallet_payments');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('wallet_payments') && ! Schema::hasTable('payments')) {
            Schema::rename('wallet_payments', 'payments');
        }
    }
};
