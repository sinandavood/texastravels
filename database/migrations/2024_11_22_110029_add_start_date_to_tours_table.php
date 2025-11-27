<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStartDateToToursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->string('start_date')->nullable()->after('days');  
            $table->string('end_date')->nullable()->after('start_date');
            $table->string('child_price')->nullable()->after('price');  
            $table->string('infant_price')->nullable()->after('child_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date', 'child_price', 'infant_price']);
        });
    }
}
