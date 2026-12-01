<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->json('sizes')->nullable()->after('stock');
            $table->json('customization')->nullable()->after('sizes');
        });

        // Satu baris cart = satu unit jersey, karena tiap unit bisa beda kustomisasi.
        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropUnique(['cart_id', 'product_id']);
            $table->json('custom_data')->nullable()->after('quantity');
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->json('custom_data')->nullable()->after('quantity');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropColumn('custom_data');
        });

        Schema::table('cart_items', function (Blueprint $table): void {
            $table->dropColumn('custom_data');
            $table->unique(['cart_id', 'product_id']);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['sizes', 'customization']);
        });
    }
};
