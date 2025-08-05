<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trading_details', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('prod_id');
            $table->string('ref_no');
            $table->string('date');
            $table->string('cost_price');
            $table->string('sale_price');
            $table->string('sub_total');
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
        Schema::dropIfExists('trading_details');
    }
}
