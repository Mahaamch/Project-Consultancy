<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblStudentDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_student_documents', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            for ($i = 1; $i <= 15; $i++) {
            $table->string('doc_name' . $i)->nullable();
            $table->string('doc_file' . $i)->nullable();
        }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_student_documents');
    }
}
