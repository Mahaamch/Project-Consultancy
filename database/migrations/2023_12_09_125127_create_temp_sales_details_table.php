<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempSalesDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_sales_details', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->string('invoice_no');
            $table->integer('user_id');
            $table->integer('customer_id');
            $table->string('product_id');
            $table->string('uom_id');
            $table->string('sub_uom');
            $table->string('qty');
            $table->string('cost_price');
            $table->string('retail_price');
            $table->string('status');
            $table->string('total_costprice');
            $table->string('total_fretailprice');
            $table->string('fretail_price');
            $table->string('discount');
            $table->string('profit');
            $table->string('sale_invoice');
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
        Schema::dropIfExists('temp_sales_details');
    }
}
