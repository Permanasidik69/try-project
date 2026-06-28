<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_phone')->nullable()->after('customer_name');
            $table->text('address')->nullable()->after('customer_phone');
            $table->string('kecamatan')->nullable()->after('address');
            $table->string('city')->nullable()->after('kecamatan');
            $table->string('province')->nullable()->after('city');
            $table->string('country')->nullable()->after('province');
            $table->string('postal_code')->nullable()->after('country');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_phone',
                'address',
                'kecamatan',
                'city',
                'province',
                'country',
                'postal_code',
            ]);
        });
    }
};
