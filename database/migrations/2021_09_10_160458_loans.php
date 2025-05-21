<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Loans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('prduct_name');
            $table->string('box');
            $table->string('pack');
            $table->string('items');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('Not Paid');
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
        Schema::dropIfExists('loans');
    }
}
