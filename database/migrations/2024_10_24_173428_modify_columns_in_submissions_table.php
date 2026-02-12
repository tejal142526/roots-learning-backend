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
            $table->renameColumn('qualification', 'organization');

            $table->dropColumn(['interested_course', 'purpose_visit', 'date','time_slot', 'industry','message']);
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
            $table->renameColumn('organization', 'qualification');

            $table->string('interested_course');
            $table->string('purpose_visit');
            $table->date('date');
            $table->string('time_slot');
            $table->string('industry');
            $table->longText('message');
        });
    }
};
