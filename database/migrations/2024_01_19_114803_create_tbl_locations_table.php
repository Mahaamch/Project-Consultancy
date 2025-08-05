<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_locations', function (Blueprint $table) {
            $table->id();
            $table->string('cand_id');
            $table->string('con_id');
            $table->string('state_id');
            $table->string('city_id');
            $table->string('town_id');
            $table->string('loc_status');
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
        Schema::dropIfExists('tbl_locations');
    }
}
