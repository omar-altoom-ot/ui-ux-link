<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // MySQL 8.0.16+ enforces CHECK constraints. SQLite tests use request validation.
    private array $checks = [
        'products' => ['products_price_check' => 'price >= 0'],
        'cart_items' => ['cart_items_quantity_check' => 'quantity > 0'],
        'smart_list_items' => [
            'smart_list_items_quantity_check' => 'quantity > 0',
            'smart_list_items_price_check' => 'unit_price IS NULL OR unit_price >= 0',
        ],
        'orders' => ['orders_totals_check' => 'subtotal >= 0 AND tax_amount >= 0 AND delivery_fee >= 0 AND total >= 0'],
        'order_items' => [
            'order_items_quantity_check' => 'quantity > 0',
            'order_items_price_check' => 'unit_price >= 0 AND line_total >= 0',
        ],
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        foreach ($this->checks as $table => $checks) {
            foreach ($checks as $name => $expression) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
            }
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
        foreach ($this->checks as $table => $checks) {
            foreach ($checks as $name => $expression) {
                DB::statement("ALTER TABLE {$table} DROP CHECK {$name}");
            }
        }
    }
};
