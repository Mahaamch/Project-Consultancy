<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblInitialYearonesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_initial_yearones', function (Blueprint $table) {
            $table->id();
            $table->string('iy_acd_req');
            $table->string('iy_min_eng_req');
            $table->string('iy_two_yrs_bach');
            $table->string('iy_acc_two_yrs_bach');
            $table->string('iy_acc_gap');
            $table->string('iy_age_lim');
            $table->string('iy_crs');
            $table->string('iy_pro_crs');
            $table->string('iy_fee_schlr');
            $table->string('iy_a_lvl_entry');
            $table->string('iy_dis_lrng');
            $table->string('iy_acc_dae');
            $table->string('iy_status');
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
        Schema::dropIfExists('tbl_initial_yearones');
    }
}
