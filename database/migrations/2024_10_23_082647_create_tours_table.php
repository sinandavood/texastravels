<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateToursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('tour_id')->nullable();
            $table->unsignedBigInteger('tour_countries_id')->nullable();
            $table->foreign('tour_countries_id')->references('id')->on('tour_countries');
            $table->string('location')->nullable();
            $table->string('days')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('activities')->nullable();
            $table->text('included')->nullable();
            $table->text('excluded')->nullable();
            $table->string('price')->nullable();
            $table->string('image')->nullable();
            $table->string('gmap')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            
            $table->index('tour_countries_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tours');
    }
}
