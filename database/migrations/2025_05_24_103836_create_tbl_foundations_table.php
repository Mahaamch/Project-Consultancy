<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblFoundationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_foundations', function (Blueprint $table) {
            $table->id();
            $table->string('fd_uni_id');
            $table->string('fd_pro');
            $table->string('fd_ug_pro');
            $table->string('fd_marks');
            $table->string('fd_pre_mstr');
            $table->string('fd_pg_pro');
            $table->string('fd_adppre_mstr');
            $table->string('fd_daepro');
            $table->string('fd_gap');
            $table->string('fd_type');
            $table->string('fd_comexp'); 
            $table->string('fd_status');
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
        Schema::dropIfExists('tbl_foundations');
    }
}
