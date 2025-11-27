<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupTicketBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('group_ticket_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('group_ticket_id')->nullable();
            $table->foreign('group_ticket_id')->references('id')->on('group_tickets');
            $table->json('flight')->nullable();
            $table->json('pax_count')->nullable();
            $table->string('amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->unsignedBigInteger('manual_payment_id')->nullable();
            $table->foreign('manual_payment_id')->references('id')->on('manual_payments');
            $table->string('payment_reference')->nullable();
            $table->unsignedBigInteger('payment_log_id')->nullable();
            $table->foreign('payment_log_id')->references('id')->on('payment_logs');
            $table->string('payment_status')->nullable();
            $table->string('booking_status')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email_id')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('group_ticket_id');
            $table->index('manual_payment_id');
            $table->index('payment_log_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('group_ticket_bookings');
    }
}
