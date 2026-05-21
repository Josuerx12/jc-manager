<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status')->default('draft')->after('coupon_id');
            $table->decimal('subtotal_amount', 10, 2)->default(0)->after('status');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('subtotal_amount');
            $table->text('notes')->nullable()->after('total_amount');
            $table->timestamp('valid_until')->nullable()->after('notes');
        });

        Schema::table('order_products', function (Blueprint $table) {
            $table->string('item_name')->nullable()->after('product_id');
            $table->decimal('unit_price', 10, 2)->default(0)->after('quantity');
            $table->decimal('total_amount', 10, 2)->default(0)->after('unit_price');
        });

        Schema::table('order_services', function (Blueprint $table) {
            $table->string('item_name')->nullable()->after('service_id');
            $table->integer('quantity')->default(1)->after('item_name');
            $table->decimal('unit_price', 10, 2)->default(0)->after('quantity');
            $table->decimal('total_amount', 10, 2)->default(0)->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('order_services', function (Blueprint $table) {
            $table->dropColumn(['item_name', 'quantity', 'unit_price', 'total_amount']);
        });

        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn(['item_name', 'unit_price', 'total_amount']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['status', 'subtotal_amount', 'discount_amount', 'notes', 'valid_until']);
        });
    }
};
