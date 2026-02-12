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
            // $table->renameColumn('session_outcome','about_event');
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
            $columnsToDrop = ['facilitator_description', 'session_objective', 'author','session_outcome'];

           
            $existingColumns = collect($columnsToDrop)->filter(function ($column) {
                return Schema::hasColumn('articles', $column);
            });

            if ($existingColumns->isNotEmpty()) {
                $table->dropColumn($existingColumns->all());
            }
        });
    }
};
