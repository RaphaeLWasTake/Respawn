<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->string('server', 30)->nullable();
            $table->unsignedInteger('original_amount')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('tax_amount')->default(0);
            $table->string('transaction_id')->nullable()->unique();
            $table->boolean('stock_reserved')->default(false);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });

        DB::table('orders')->orderBy('id')->each(function (object $order): void {
            DB::table('orders')->where('id', $order->id)->update([
                'original_amount' => $order->amount,
                'transaction_id' => 'TRX-'.strtoupper(Str::uuid()->toString()),
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);
            $table->dropColumn([
                'email',
                'server',
                'original_amount',
                'discount_amount',
                'tax_amount',
                'transaction_id',
                'stock_reserved',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
