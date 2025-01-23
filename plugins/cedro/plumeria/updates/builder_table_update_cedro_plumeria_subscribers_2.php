<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaSubscribers2 extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_subscribers', function($table)
        {
            $table->string('request_page')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_subscribers', function($table)
        {
            $table->dropColumn('request_page');
        });
    }
}
