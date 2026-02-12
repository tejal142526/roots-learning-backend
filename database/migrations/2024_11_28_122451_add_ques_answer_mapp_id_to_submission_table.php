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
        Schema::table('submissions', function (Blueprint $table) {
            $table->unsignedBigInteger('ques_answer_mapp_id')->nullable()->after('any_query');
            $table->foreign('ques_answer_mapp_id')->references('id')->on('question_answer_mappings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropForeign(['ques_answer_mapp_id']);
            $table->dropColumn('ques_answer_mapp_id');
        });
    }
};
