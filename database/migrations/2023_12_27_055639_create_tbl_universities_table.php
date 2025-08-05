<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblUniversitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_universities', function (Blueprint $table) {
            $table->id();
            $table->string('uni_name');
            $table->string('uni_address');
            $table->string('uni_rej_points');
            $table->string('uni_branch_camp');
            $table->string('uni_main_camp');
            $table->string('uni_intake');
            $table->string('uni_rank');
            $table->string('uni_jan_courses');
            $table->string('uni_agent_portal');
            $table->string('uni_comp_exp');
            $table->string('uni_def_process');
            $table->string('uni_pg_deg');
            $table->string('uni_status');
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
        Schema::dropIfExists('tbl_universities');
    }
}
