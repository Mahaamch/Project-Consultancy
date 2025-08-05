<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblLanguageTestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_language_tests', function (Blueprint $table) {
            $table->id();
            $table->string('engtst_ielts');
            $table->string('engtst_pte');
            $table->string('engtst_tri_clg');
            $table->string('engtst_lngcrt');
            $table->string('engtst_lvltst');
            $table->string('engtst_ieltsacdmc');
            $table->string('engtst_pteacdmc');
            $table->string('engtst_oxfrdellt');
            $table->string('engtst_oet');
            $table->string('engtst_toefl');
            $table->string('engtst_doulingo');
            $table->string('engtst_pswrd');
            $table->string('engtst_lngcert_esol');
            $table->string('engtst_moiaccpt');
            $table->string('engtst_unitst');
            $table->string('engtst_intrnltst');
            $table->string('engtst_intrnlbch');
            $table->string('engtst_intrnlbch_b');
            $table->string('engtst_englng');
            $table->string('engtst_oxfr_aqa');
            $table->string('engtst_gatehouse');
            $table->string('engtst_englng_exmptn');
            $table->string('engtst_feeofr');
            $table->string('engtst_othrtst');
            $table->string('engtst_ieltsqlfy');
            $table->string('engtst_selt_ug');
            $table->string('engtst_selt_pg');
            $table->string('engtst_status');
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
        Schema::dropIfExists('tbl_language_tests');
    }
}
