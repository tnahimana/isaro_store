<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('reception_doctor')->nullable();
            $table->string('reception_status')->nullable();
            $table->unsignedInteger('consultation_doctor')->nullable();
            $table->string('consultation_status')->nullable();
            $table->string('consultation_description')->nullable();
            $table->unsignedInteger('laboratory_doctor')->nullable();
            $table->string('laboratory_status')->nullable();
            $table->string('laboratory_description')->nullable();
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
        Schema::dropIfExists('consultations');
    }
}
