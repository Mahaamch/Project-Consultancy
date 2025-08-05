<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblDeadlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_deadlines', function (Blueprint $table) {
            $table->id();
            $table->string('dl_pw');
            $table->string('dl_ug');
            $table->string('dl_pg');
            $table->string('dl_defrl');
            $table->string('dl_offer_acc');
            $table->string('dl_meetcon');
            $table->string('dl_kira');
            $table->string('dl_agntportal');
            $table->string('dl_compliance');
            $table->string('dl_fee_dep');
            $table->string('dl_credible');
            $table->string('dl_cas_req');
            $table->string('dl_welcom');
            $table->string('dl_cas_issue');
            $table->string('dl_cas_ready');
            $table->string('dl_enroll');
            $table->string('dl_orient');
            $table->string('dl_strt_teach');
            $table->string('dl_lst_arivl');
            $table->string('dl_status');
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
        Schema::dropIfExists('tbl_deadlines');
    }
}
