<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblFeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_fees', function (Blueprint $table) {
            $table->id();
            $table->string('cand_id');
            $table->string('fee_ini_deposit');
            $table->string('fee_total');
            $table->string('fee_enroll');
            $table->string('fee_tillcas');
            $table->string('fee_install_plan');
            $table->string('fee_status');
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
        Schema::dropIfExists('tbl_fees');
    }
}
