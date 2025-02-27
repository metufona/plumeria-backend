<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaFeedback2 extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_feedback', function($table)
        {
            $table->date('date_in')->nullable();
            $table->date('date_out')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_feedback', function($table)
        {
            $table->dropColumn('date_in');
            $table->dropColumn('date_out');
        });
    }
}
