<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblDispatchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_dispatches', function (Blueprint $table) {
            $table->id();
            $table->Integer('cust_id');
            $table->Integer('user_id');
            $table->date('sale_date');
            $table->string('order_total');
            $table->string('invoice_number');
            $table->string('discount');
            $table->string('total_amount');
            $table->string('payment_amount');
            $table->string('change_amount');
            $table->string('payment_method');
            $table->string('profit');
            $table->string('address');
            $table->string('transporter_id');
            $table->string('freight_exp');
            $table->string('labour_exp');
            $table->string('builty_no');
            $table->string('vehicle_no');
            $table->string('dispatch_status');
            $table->string('status');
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
        Schema::dropIfExists('tbl_dispatches');
    }
}
