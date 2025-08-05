<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblApplicationProcessingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_application_processings', function (Blueprint $table) {
            $table->id();
            $table->string('app_stu_ofr');
            $table->string('app_cnfrm_pro');
            $table->string('app_crdblty');
            $table->string('app_intrvw_pro');
            $table->string('app_intrvw_cndct');
            $table->string('app_intrvw_no');
            $table->string('app_intrvw_attmpts');
            $table->string('app_intrvw_outcms');
            $table->string('app_cas_pro');
            $table->string('app_amndmnt_pro');
            $table->string('app_bnk_stmnt');
            $table->string('app_visa_undrpro');
            $table->string('app_doc_cas_issue');
            $table->string('app_cas_pro_time');
            $table->string('app_pro_time');
            $table->string('app_ug');
            $table->string('app_methd');
            $table->string('app_sop');
            $table->string('app_status');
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
        Schema::dropIfExists('tbl_application_processings');
    }
}
