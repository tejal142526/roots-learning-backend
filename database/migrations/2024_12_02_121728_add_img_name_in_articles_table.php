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
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('seo_image_name');
            $table->dropColumn('seo_alt_text');
            $table->dropColumn('seo_image_title');
        });
    }
};
