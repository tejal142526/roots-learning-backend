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
        Schema::create('skills_questions', function (Blueprint $table) {
            $table->id();
            $table->string('questions');
            $table->unsignedBigInteger('skills_id')->nullable();
            $table->string('status')->nullable()->comment('1: Active , 2: Inactive');
            $table->foreign('skills_id')->references('id')->on('skills_masters')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('skills_masters');
    }
};
