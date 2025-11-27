<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManualPaymentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manual_payment_details', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('ac_no')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('iban')->nullable();
            $table->string('benifit_no')->nullable();
            $table->string('scanner')->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('manual_payment_details');
    }
}
