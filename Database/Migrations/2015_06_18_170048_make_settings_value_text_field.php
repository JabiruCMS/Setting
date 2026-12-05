<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class MakeSettingsValueTextField extends Migration
{
    /**
     * Run the migrations.
     * @return void
     */
    public function up()
    {
        Schema::table('setting__settings', function (Blueprint $table) {
            $table->text('plainValue')->nullable()->change();
        });
        Schema::table('setting__setting_translations', function (Blueprint $table) {
            $table->text('value')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     * @return void
     */
    public function down()
    {
        Schema::table('setting__settings', function (Blueprint $table) {
            $table->string('plainValue')->change();
        });
        Schema::table('setting__setting_translations', function (Blueprint $table) {
            $table->string('value')->change();
        });
    }
}
