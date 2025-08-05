<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblIntakeDealinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_intake_dealines', function (Blueprint $table) {
            $table->id();
            $table->string('ddl_month')->nullable();
            $table->string('ddl_date')->nullable();
            $table->integer('ddl_uni_id')->nullable();
            $table->string('ddl_status')->nullable();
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
        Schema::dropIfExists('tbl_intake_dealines');
    }
}
