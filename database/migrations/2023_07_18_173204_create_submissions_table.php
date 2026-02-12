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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('qualification')->nullable();
            $table->string('interested_course')->nullable();
            $table->string('any_query')->nullable();
            $table->string('purpose_visit')->nullable();
            $table->date('date')->nullable();
            $table->time('time', $precision = 0)->nullable();
            $table->string('industry')->nullable();
            $table->tinyInteger('type')->comment('1.admission-form, 2.book-visit, 3.newsletter, 4.startups');
            $table->tinyInteger('status')->default('1')->comment('1.active, 2.not active');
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
        Schema::dropIfExists('submissions');
    }
};
