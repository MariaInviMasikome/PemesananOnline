<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // default 'paid' supaya transaksi lama dari POS tetap dianggap selesai
            $table->string('status', 20)->default('paid')->after('delivery');
            $table->unsignedBigInteger('customer_id')->nullable()->after('user_id');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['status', 'customer_id', 'confirmed_at', 'paid_at']);
        });
    }
};