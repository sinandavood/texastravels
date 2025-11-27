<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisaPacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visa_packs', function (Blueprint $table) {
            $table->id();
            $table->string('pack_id')->nullable();
            $table->unsignedBigInteger('visa_countries_id')->nullable();
            $table->foreign('visa_countries_id')->references('id')->on('visa_countries');
            $table->unsignedBigInteger('visa_types_id')->nullable();
            $table->foreign('visa_types_id')->references('id')->on('visa_types');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('details_points')->nullable();
            $table->string('price')->nullable();
            $table->string('form_type')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            
            $table->index('visa_countries_id');
            $table->index('visa_types_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visa_packs');
    }
}
