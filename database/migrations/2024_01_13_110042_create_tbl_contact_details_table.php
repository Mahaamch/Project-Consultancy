<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblContactDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_contact_details', function (Blueprint $table) {
            $table->id();
            $table->string('cont_con_mngr');
            $table->string('cont_whtsapp');
            $table->string('cont_admsn_team');
            $table->string('cont_fince_dprt');
            $table->string('cont_cmplnce_dprt');
            $table->string('cont_app_tag');
            $table->string('cont_mrkt_team');
            $table->string('cont_brdcst');
            $table->string('cont_status');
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
        Schema::dropIfExists('tbl_contact_details');
    }
}
