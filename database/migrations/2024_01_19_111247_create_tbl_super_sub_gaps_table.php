<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblSuperSubGapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_super_sub_gaps', function (Blueprint $table) {
            $table->id();
            $table->string('cand_id');
            $table->string('gap_id');
            $table->string('subgap_id');
            $table->string('supsubgap_lvl');
            $table->string('supsubgap_status');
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
        Schema::dropIfExists('tbl_super_sub_gaps');
    }
}
