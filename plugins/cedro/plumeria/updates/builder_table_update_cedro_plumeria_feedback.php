<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaFeedback extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_feedback', function($table)
        {
            $table->string('request_page')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_feedback', function($table)
        {
            $table->dropColumn('request_page');
        });
    }
}
