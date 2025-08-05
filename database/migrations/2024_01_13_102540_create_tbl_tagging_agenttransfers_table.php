<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblTaggingAgenttransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_tagging_agenttransfers', function (Blueprint $table) {
            $table->id();
            $table->string('tag_trans');
            $table->string('tag_agnt_trans');
            $table->string('tag_trans_frm');
            $table->string('tag_trans_gudlne');
            $table->string('tag_trans_dlne');
            $table->string('tag_trans_time');
            $table->string('tag_prsnl_email');
            $table->string('tag_status');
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
        Schema::dropIfExists('tbl_tagging_agenttransfers');
    }
}
