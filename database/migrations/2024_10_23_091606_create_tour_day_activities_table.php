<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourDayActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_day_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tours_id')->nullable();
            $table->foreign('tours_id')->references('id')->on('tours');
            $table->string('d_num')->nullable();
            $table->string('day')->nullable();
            $table->text('activity')->nullable();
            $table->timestamps();
            
            $table->index('tours_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tour_day_activities');
    }
}
