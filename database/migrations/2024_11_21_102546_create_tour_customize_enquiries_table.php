<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTourCustomizeEnquiriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tour_customize_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('enq_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('tour_id')->nullable();
            $table->foreign('tour_id')->references('id')->on('tours');
            $table->string('no_of_days')->nullable();
            $table->string('travel_date')->nullable();
            $table->json('passengers')->nullable();
            $table->text('instruction')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email_id')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('tour_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tour_customize_enquiries');
    }
}
