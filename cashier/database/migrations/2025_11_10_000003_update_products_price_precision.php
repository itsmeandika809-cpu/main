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
        // Update price column to support larger values (up to 9,999,999,999.99)
        DB::statement("ALTER TABLE `products` MODIFY `price` DECIMAL(12,2) NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert to original precision
        DB::statement("ALTER TABLE `products` MODIFY `price` DECIMAL(10,2) NOT NULL");
    }
};
