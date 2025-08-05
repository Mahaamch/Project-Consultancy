<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_sales', function (Blueprint $table) {
            $table->id();
            $table->Integer('cust_id');
            $table->Integer('user_id');
            $table->date('sale_date');
            $table->string('order_total');
            $table->string('invoice_number');
            $table->string('discount');
            $table->string('invoice_no');
            $table->string('total_amount');
            $table->string('payment_amount');
            $table->string('change_amount');
            $table->string('payment_method');
            $table->string('vehicle_no');
            $table->string('builty_no');
            $table->string('labour_exp');
            $table->string('freight_exp');
            $table->string('address');
            $table->string('status');
            $table->string('profit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_sales');
    }
}
