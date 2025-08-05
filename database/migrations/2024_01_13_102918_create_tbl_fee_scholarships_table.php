<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblFeeScholarshipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_fee_scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('feeschlr_ini_depst');
            $table->string('feeschlr_pymnt');
            $table->string('feeschlr_crs');
            $table->string('feeschlr_ug_crs');
            $table->string('feeschlr_pg_crs');
            $table->string('feeschlr_pak_stu');
            $table->string('feeschlr_pak_mthd');
            $table->string('feeschlr_intslmnt');
            $table->string('feeschlr_refnd');
            $table->string('feeschlr_ackndgmnt');
            $table->string('feeschlr_placment');
            $table->string('feeschlr_status');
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
        Schema::dropIfExists('tbl_fee_scholarships');
    }
}
