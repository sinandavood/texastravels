<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('group_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id')->nullable();
            $table->unsignedBigInteger('airlines_id')->nullable();
            $table->foreign('airlines_id')->references('id')->on('airlines');
            $table->string('flight_no')->nullable();
            $table->string('seats')->nullable();
            $table->string('from_airport')->nullable();
            $table->string('to_airport')->nullable();
            $table->string('dep_date')->nullable();
            $table->string('arv_date')->nullable();
            $table->string('dep_time')->nullable();
            $table->string('arv_time')->nullable();
            $table->string('stops')->nullable();
            $table->string('baggage')->nullable();
            $table->string('refund_type')->nullable();
            $table->string('price')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            
            $table->index('airlines_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('group_tickets');
    }
}
