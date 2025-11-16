<?php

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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_number')->nullable()->after('shipping_country');
            $table->string('tracking_url')->nullable()->after('tracking_number');
            $table->string('shipping_carrier')->nullable()->after('tracking_url');
            $table->string('shipping_service')->nullable()->after('shipping_carrier');
            $table->decimal('shipping_cost', 10, 2)->nullable()->after('shipping_service');
            $table->string('easypost_shipment_id')->nullable()->after('shipping_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_number',
                'tracking_url',
                'shipping_carrier',
                'shipping_service',
                'shipping_cost',
                'easypost_shipment_id',
            ]);
        });
    }
};
