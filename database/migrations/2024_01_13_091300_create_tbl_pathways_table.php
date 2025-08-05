<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPathwaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_pathways', function (Blueprint $table) {
            $table->id();
            $table->string('pw_pro');
            $table->string('pw_ug_pro');
            $table->string('pw_marks');
            $table->string('pw_pre_mstr');
            $table->string('pw_pg_pro');
            $table->string('pw_adppre_mstr');
            $table->string('pw_daepro');
            $table->string('pw_gap');
            $table->string('pw_comexp');
            $table->string('status');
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
        Schema::dropIfExists('tbl_pathways');
    }
}
