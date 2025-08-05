<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblAdditionalInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_additional_infos', function (Blueprint $table) {
            $table->id();
            $table->string('addinfo_emp_rate');
            $table->string('addinfo_further_feature');
            $table->string('addinfo_selng_feature');
            $table->string('addinfo_status');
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
        Schema::dropIfExists('tbl_additional_infos');
    }
}
