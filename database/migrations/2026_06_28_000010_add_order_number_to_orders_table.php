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
            $table->string('order_number')->nullable()->unique()->after('id');
        });

        $orders = DB::table('orders')->get();
        foreach ($orders as $order) {
            if (empty($order->order_number)) {
                $orderNumber = now()->format('Ymd') . strtoupper(Str::random(8));
                while (DB::table('orders')->where('order_number', $orderNumber)->exists()) {
                    $orderNumber = now()->format('Ymd') . strtoupper(Str::random(8));
                }
                DB::table('orders')->where('id', $order->id)->update(['order_number' => $orderNumber]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('order_number');
        });
    }
};
