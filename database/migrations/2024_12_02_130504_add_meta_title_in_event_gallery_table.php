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
        Schema::table('event_gallery', function (Blueprint $table) {
            $table->string('meta_title')->after('image_size')->nullable();
            $table->string('meta_keywords')->after('meta_title')->nullable();
            $table->string('meta_description')->after('meta_keywords')->nullable();
            $table->string('focus_phrase')->nullable()->after('meta_description');
            $table->string('phrase_synonyms')->nullable()->after('focus_phrase');
            $table->string('canonical_url')->nullable()->after('phrase_synonyms');
            $table->string('schema')->nullable()->after('canonical_url');
            $table->string('seo_image_name')->nullable()->after('schema');
            $table->string('seo_alt_text')->nullable()->after('seo_image_name');
            $table->string('seo_image_title')->nullable()->after('seo_alt_text');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('event_gallery', function (Blueprint $table) {
            $table->dropColumn('meta_title');
            $table->dropColumn('meta_keywords');
            $table->dropColumn('meta_description');
            $table->dropColumn('focus_phrase');
            $table->dropColumn('phrase_synonyms');
            $table->dropColumn('canonical_url');
            $table->dropColumn('schema');
            $table->dropColumn('seo_image_name');
            $table->dropColumn('seo_alt_text');
            $table->dropColumn('seo_image_title');
        });
    }
};
