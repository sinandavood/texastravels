<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('banners', function (Blueprint $table) {
        $table->id();
        $table->string('banner_id')->unique()->nullable();
        $table->string('title')->nullable();
        $table->string('subtitle')->nullable();
        $table->string('button_text')->nullable();
        $table->string('button_link')->nullable();
        $table->string('image'); // stored path under storage/app/public
        $table->integer('position')->default(0); // order in slider
        $table->enum('status', ['Active','Inactive'])->default('Active');
        $table->timestamp('starts_at')->nullable(); // optional scheduling
        $table->timestamp('ends_at')->nullable();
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
        Schema::dropIfExists('banners');
    }
}
