<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblLanguageSuperSubRequirmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_language_super_sub_requirments', function (Blueprint $table) {
            $table->id();
            $table->string('cand_id');
            $table->string('lang_id');
            $table->string('sublang_id');
            $table->string('supsublang_crs');
            $table->string('supsublang_status');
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
        Schema::dropIfExists('tbl_language_super_sub_requirments');
    }
}
