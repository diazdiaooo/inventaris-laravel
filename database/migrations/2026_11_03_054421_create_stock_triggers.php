<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_triggers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_before_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_after_insert');

        // Tolak stok keluar yang melebihi saldo
        DB::unprepared("
            CREATE TRIGGER trg_transactions_before_insert
            BEFORE INSERT ON transactions FOR EACH ROW
            BEGIN
                DECLARE current_stock INT;
                IF NEW.type = 'out' THEN
                    SELECT stock INTO current_stock FROM products WHERE id = NEW.product_id;
                    IF current_stock < NEW.quantity THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak mencukupi';
                    END IF;
                END IF;
            END
        ");

        // Update stok otomatis setelah transaksi tercatat
        DB::unprepared("
            CREATE TRIGGER trg_transactions_after_insert
            AFTER INSERT ON transactions FOR EACH ROW
            BEGIN
                UPDATE products
                SET stock = stock + IF(NEW.type = 'in', NEW.quantity, -NEW.quantity)
                WHERE id = NEW.product_id;
            END
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_before_insert');
            DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_after_insert');
        }

        Schema::dropIfExists('stock_triggers');

    }
    
};