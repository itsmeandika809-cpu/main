<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update payment_method enum to support new payment methods
        DB::statement("ALTER TABLE `sales` MODIFY `payment_method` ENUM('cash', 'debit', 'credit', 'qris') NOT NULL DEFAULT 'cash'");
        
        // Make product_name nullable in sale_items
        DB::statement("ALTER TABLE `sale_items` MODIFY `product_name` VARCHAR(255) NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to old payment methods
        DB::statement("ALTER TABLE `sales` MODIFY `payment_method` ENUM('cash', 'card', 'transfer') NOT NULL DEFAULT 'cash'");
        
        // Make product_name not nullable again
        DB::statement("ALTER TABLE `sale_items` MODIFY `product_name` VARCHAR(255) NOT NULL");
    }
};
