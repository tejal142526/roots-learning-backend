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
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable()->comment('1:About Us, 2. Contact, 3. Resourse');
            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->string('image_size')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('focus_phrase')->nullable();
            $table->string('phrase_synonyms')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('schema')->nullable();
            $table->string('seo_image_name')->nullable();
            $table->string('seo_alt_text')->nullable();
            $table->string('seo_image_title')->nullable();
            $table->string('status')->nullable()->comment('1. Active,2.Inactive');
            $table->timestamps();
            $table->SoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('page_contents');
    }
};
