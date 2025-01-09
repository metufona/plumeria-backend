<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaTeam extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_team', function($table)
        {
            $table->boolean('active')->default(true);
            $table->integer('order')->default(100);
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_team', function($table)
        {
            $table->dropColumn('active');
            $table->dropColumn('order');
        });
    }
}
