<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThemeToSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('primary_color')->default('#E11D48')->after('email');
            $table->string('accent_color')->default('#7C3AED')->after('primary_color');
            $table->string('font_family')->default('Inter')->after('accent_color');
            $table->string('active_theme')->default('rose_noir')->after('font_family');
            $table->text('sections_config')->nullable()->after('active_theme');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'accent_color', 'font_family', 'active_theme', 'sections_config']);
        });
    }
}
