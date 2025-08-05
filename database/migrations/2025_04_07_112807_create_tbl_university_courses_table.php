<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblUniversityCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_university_courses', function (Blueprint $table) {
            $table->id();
            $table->string('university_id');
            $table->string('crs_name');
            $table->string('crs_fee');
            $table->string('crs_duration');
            $table->string('crs_intake');
            $table->string('crs_topup');
            $table->string('crs_foundation');
            $table->string('crs_if_ug');
            $table->string('crs_status');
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
        Schema::dropIfExists('tbl_university_courses');
    }
}
