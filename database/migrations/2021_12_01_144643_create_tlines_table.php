<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTlinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tlines', function (Blueprint $table) {
            $table->id();
            $table->integer('tableau_id')->default(0);
            $table->dateTime('heure_full');
            $table->double('before_full')->default(0);
            $table->double('after_full')->default(0);
            $table->double('full')->default(0);
            $table->dateTime('heure_chute')->nullable();
            $table->double('before_chute')->default(0);
            $table->double('after_chute')->default(0);
            $table->double('chute')->default(0);
            $table->integer('unite_id')->default(0);
            $table->double('kilometrage')->default(0);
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
        Schema::dropIfExists('tlines');
    }
}
