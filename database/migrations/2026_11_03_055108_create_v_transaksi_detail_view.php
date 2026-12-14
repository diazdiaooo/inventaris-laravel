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
    DB::statement('DROP VIEW IF EXISTS v_transaksi_detail');
    DB::statement("
        CREATE VIEW v_transaksi_detail AS
        SELECT t.id, t.transaction_date, t.type, t.quantity, t.unit_price,
               t.reference, t.notes, t.user_id,
               p.sku, p.name AS product_name,
               s.name AS supplier_name,
               u.name AS user_name
        FROM transactions t
        JOIN products p ON p.id = t.product_id
        LEFT JOIN suppliers s ON s.id = t.supplier_id
        LEFT JOIN users u ON u.id = t.user_id
    ");
}

public function down(): void
{
    DB::statement('DROP VIEW IF EXISTS v_transaksi_detail');
}
};