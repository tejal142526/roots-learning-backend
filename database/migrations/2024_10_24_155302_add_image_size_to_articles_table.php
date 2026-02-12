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
            $table->integer('image_size')->nullable()->change();
            $table->string('video_thumbnail')->nullable()->after('image_size');
            $table->string('video_thumbnail_size')->nullable()->after('video_thumbnail');
            $table->string('video_url')->nullable()->after('video_thumbnail_size');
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
            $table->integer('image_size')->nullable(false)->change();
            $table->dropColumn('video_thumbnail');
            $table->dropColumn('video_thumbnail_size');
            $table->dropColumn('video_url');
        });
    }
};
