<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblPostgraduatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_postgraduates', function (Blueprint $table) {
            $table->id();
            $table->string('pg_lvl_six');
            $table->string('pg_lvl_five');
            $table->string('pg_bachmas_pro');
            $table->string('pg_gap');
            $table->string('pg_dis_learn');
            $table->string('pg_placment');
            $table->string('pg_status');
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
        Schema::dropIfExists('tbl_postgraduates');
    }
}
