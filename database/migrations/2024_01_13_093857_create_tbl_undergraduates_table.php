<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblUndergraduatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_undergraduates', function (Blueprint $table) {
            $table->id();
            $table->string('ug_hssc');
            $table->string('ug_marks');
            $table->string('ug_bach_deg');
            $table->string('ug_dis_learn');
            $table->string('ug_gap');
            $table->string('ug_dae');
            $table->string('ug_credit_trans');
            $table->string('ug_topup');
            $table->string('ug_topup_req');
            $table->string('ug_placment');
            $table->string('ug_status');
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
        Schema::dropIfExists('tbl_undergraduates');
    }
}
