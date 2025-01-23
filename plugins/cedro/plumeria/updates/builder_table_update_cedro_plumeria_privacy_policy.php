<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaPrivacyPolicy extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_privacy_policy', function($table)
        {
            $table->smallInteger('order')->nullable()->unsigned();
            $table->boolean('active')->default(true);
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_privacy_policy', function($table)
        {
            $table->dropColumn('order');
            $table->dropColumn('active');
        });
    }
}
