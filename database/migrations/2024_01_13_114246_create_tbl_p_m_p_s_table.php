<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPMPSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_p_m_p_s', function (Blueprint $table) {
            $table->id();
            $table->string('pmp_ofr_sngl');
            $table->string('pmp_acdm_req');
            $table->string('pmp_two_yrs_bach_mstr');
            $table->string('pmp_min_req');
            $table->string('pmp_age_lim');
            $table->string('pmp_gap_lim');
            $table->string('pmp_eng_tst');
            $table->string('pmp_svn_lvl_diploma');
            $table->string('pmp_dis_lrng');
            $table->string('pmp_fee_schlr');
            $table->string('pmp_crs');
            $table->string('pmp_pro_crs');
            $table->string('pmp_status');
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
        Schema::dropIfExists('tbl_p_m_p_s');
    }
}
