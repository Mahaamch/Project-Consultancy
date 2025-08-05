<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPathwayQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_pathway_questions', function (Blueprint $table) {
            $table->id();
            $table->string('pwqstn_ify');
            $table->string('pwqstn_acdmc_requirment');
            $table->string('pwqstn_min_req');
            $table->string('pwqstn_acdmc_req_ify');
            $table->string('pwqstn_acdmc_req');
            $table->string('pwqstn_gap_ify');
            $table->string('pwqstn_age_ify');
            $table->string('pwqstn_crs_ify');
            $table->string('pwqstn_pro_crs');
            $table->string('pwqstn_fee_schlr_ify');
            $table->string('pwqstn_accpt_dae');
            $table->string('pwqstn_entry_ify');
            $table->string('pwqstn_distnce_learning');
            $table->string('pwqstn_status');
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
        Schema::dropIfExists('tbl_pathway_questions');
    }
}
