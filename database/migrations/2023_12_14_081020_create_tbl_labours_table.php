<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblLaboursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_labours', function (Blueprint $table) {
            $table->id();
            $table->string('labour_name');
            $table->string('cnic');
            $table->string('address');
            $table->string('contact');
            $table->string('email');
            $table->string('contact_person_one');
            $table->string('contact_person_two');
            $table->string('sec_contact');
            $table->string('third_contact');
            $table->string('labour_image');
            $table->string('status');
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
        Schema::dropIfExists('tbl_labours');
    }
}
