<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblDegreesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_degrees', function (Blueprint $table) {
            $table->id();
            $table->string('cand_id');
            $table->string('deg_lvl');
            $table->string('deg_subj');
            $table->string('deg_institute');
            $table->string('deg_comp_year');
            $table->string('deg_percentage');
            $table->string('deg_intake');
            $table->string('deg_recom');
            $table->string('deg_recom_by');
            $table->string('deg_gap_year');
            $table->string('deg_previous');
            $table->string('deg_pre_percentage');
            $table->string('deg_pro_apply');
            $table->string('deg_status');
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
        Schema::dropIfExists('tbl_degrees');
    }
}
