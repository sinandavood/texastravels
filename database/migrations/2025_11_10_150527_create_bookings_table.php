<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('urn')->nullable(); // From API response
        $table->string('status')->nullable(); // Booking status
        $table->string('payment_status')->default('Pending');
        $table->string('payment_method')->default('API');
        $table->decimal('amount', 10, 2)->nullable();
        $table->json('flight')->nullable(); // Flight details
        $table->json('passengers')->nullable(); // Passenger details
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
        Schema::dropIfExists('bookings');
    }
}
