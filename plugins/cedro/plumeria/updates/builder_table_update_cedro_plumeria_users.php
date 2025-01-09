<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaUsers extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_users', function($table)
        {
            $table->boolean('active')->default(true);
            $table->integer('sort')->default(10);
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_users', function($table)
        {
            $table->dropColumn('active');
            $table->dropColumn('sort');
        });
    }
}
