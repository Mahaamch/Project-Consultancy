<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblDispatchDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_dispatch_detais', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('invoice_number');
            $table->integer('user_id');
            $table->integer('customer_id');
            $table->integer('product_id');
            $table->string('cost_price');
            $table->string('retail_price');
            $table->string('sub_uom');
            $table->string('uom_id');
            $table->string('total_costprice');
            $table->string('total_fretailprice');
            $table->string('fretail_price');
            $table->string('discount');
            $table->string('sale_invoice');
            $table->string('profit');
            $table->string('qty');
            $table->string('dispatch_qty');
            $table->string('remaining_qty');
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
        Schema::dropIfExists('tbl_dispatch_detais');
    }
}
