<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblSuperVisorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_super_visors', function (Blueprint $table) {
            $table->id();
            $table->string('sup_name');
            $table->string('sup_cnic');
            $table->string('sup_address');
            $table->string('sup_contact');
            $table->string('sup_email');
            $table->string('sup_contact_person_one');
            $table->string('sup_contact_person_two');
            $table->string('sup_sec_contact');
            $table->string('sup_third_contact');
            $table->string('sup_image');
            $table->string('sup_status');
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
        Schema::dropIfExists('tbl_super_visors');
    }
}
