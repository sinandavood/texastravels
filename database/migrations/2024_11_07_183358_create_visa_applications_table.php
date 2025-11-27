<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisaApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visa_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('visa_pack_id')->nullable();
            $table->foreign('visa_pack_id')->references('id')->on('visa_packs');
            $table->string('visa_pack')->nullable();
            $table->string('amount')->nullable();
            $table->string('f_name')->nullable();
            $table->string('l_name')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->string('passport_no')->nullable();
            $table->string('pp_doe')->nullable();
            $table->string('passport_doc')->nullable();
            $table->string('photo_doc')->nullable();
            $table->string('bank_doc')->nullable();
            $table->string('doc_four')->nullable();
            $table->string('doc_five')->nullable();
            $table->string('payment_method')->nullable();
            $table->unsignedBigInteger('manual_payment_id')->nullable();
            $table->foreign('manual_payment_id')->references('id')->on('manual_payments');
            $table->string('payment_reference')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('application_status')->nullable();
            $table->unsignedBigInteger('payment_log_id')->nullable();
            $table->foreign('payment_log_id')->references('id')->on('payment_logs');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('visa_pack_id');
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
        Schema::dropIfExists('visa_applications');
    }
}
