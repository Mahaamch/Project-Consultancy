<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblTopupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_topups', function (Blueprint $table) {
            $table->id();
            $table->string('topup_uni_id');
            $table->string('topup_pro');
            $table->string('topup_ug_pro');
            $table->string('topup_marks');
            $table->string('topup_pre_mstr');
            $table->string('topup_pg_pro');
            $table->string('topup_adppre_mstr');
            $table->string('topup_daepro');
            $table->string('topup_gap');
            $table->string('topup_type');
            $table->string('topup_comexp'); 
            $table->string('topup_status');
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
        Schema::dropIfExists('tbl_topups');
    }
}
