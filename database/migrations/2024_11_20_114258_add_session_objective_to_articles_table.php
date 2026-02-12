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
        Schema::table('articles', function (Blueprint $table) {
            $table->longText('session_objective')->nullable()->after('meta_description');
            $table->longText('facilitator_description')->nullable()->after('session_objective');
            $table->longText('session_outcome')->nullable()->after('facilitator_description');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('session_objective');
            $table->dropColumn('facilitator_description');
            $table->dropColumn('session_outcome');
        });
    }
};
