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
            $table->string('focus_phrase')->nullable()->after('meta_description');
            $table->string('phrase_synonyms')->nullable()->after('focus_phrase');
            $table->string('canonical_url')->nullable()->after('phrase_synonyms');
            $table->string('schema')->nullable()->after('canonical_url');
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
            $table->dropColumn('focus_phrase');
            $table->dropColumn('phrase_synonyms');
            $table->dropColumn('canonical_url');
            $table->dropColumn('schema');
        });
    }
};
