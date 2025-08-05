<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblCandidatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('so_id');
            $table->string('po_id');
            $table->string('counsellor_id');
            $table->string('branch_id');
            $table->string('cand_op');
            $table->string('cand_name');
            $table->string('cand_f_name');
            $table->string('cand_l_name');
            $table->string('cand_gender');
            $table->string('cand_partner');
            $table->string('cand_pic');
            $table->string('cand_dob');
            $table->string('cand_age');
            $table->string('cand_marital');
            $table->string('cand_take_dep');
            $table->string('cand_bform');
            $table->string('cand_address');
            $table->string('cand_mobile');
            $table->string('cand_email');
            $table->string('cand_visarefusal');
            $table->string('cand_dep');
            $table->string('cand_status');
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
        Schema::dropIfExists('tbl_candidates');
    }
}
