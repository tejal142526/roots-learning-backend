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
        Schema::create('question_answer_mappings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('skills_id')->nullable();
            $table->unsignedBigInteger('skills_questions_id')->nullable();
            $table->unsignedBigInteger('answer_masters_id')->nullable();
            $table->string('score')->nullable();
            $table->string('status')->nullable()->comment('1: Active , 2: Inactive');
            $table->foreign('skills_id')->references('id')->on('skills_masters')->onDelete('cascade');
            $table->foreign('skills_questions_id')->references('id')->on('skills_questions')->onDelete('cascade');
            $table->foreign('answer_masters_id')->references('id')->on('answer_masters')->onDelete('cascade');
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
        Schema::dropIfExists('question_answer_mappings');
    }
};
