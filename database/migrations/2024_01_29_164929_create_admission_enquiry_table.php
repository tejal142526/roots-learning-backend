<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admission_enquiry', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('emailid', 200)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('sendotp', 10)->nullable();
            $table->boolean('verification_status')->nullable()->default(false);
            $table->string('qualification', 200)->nullable();
            $table->integer('experience')->nullable();
            $table->string('state', 200)->nullable();
            $table->string('city', 200)->nullable();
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
        Schema::dropIfExists('admission_enquiry');
    }
};
