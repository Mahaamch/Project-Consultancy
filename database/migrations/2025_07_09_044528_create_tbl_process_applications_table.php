<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblProcessApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('tbl_process_applications', function (Blueprint $table) {
    $table->id();
    $table->Integer('process_cand_id');
    $table->string('process_status')->nullable();
    $table->string('process_notes')->nullable();
    $table->date('process_date')->nullable();
    $table->Integer('process_by')->nullable();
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
        Schema::dropIfExists('tbl_process_applications');
    }
}
