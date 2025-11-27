<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlightBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void {
        Schema::create('flight_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('urn')->nullable(); // from API response
            $table->string('fsc'); // Flight Search Code
            $table->string('email');
            $table->string('dial_code');
            $table->string('mobile_number');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('status')->default('PENDING'); // BOOKED / TICKETED / FAILED
            $table->boolean('is_air_payment_required')->default(false);
            $table->json('raw_response')->nullable();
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
        Schema::dropIfExists('flight_bookings');
    }
}
