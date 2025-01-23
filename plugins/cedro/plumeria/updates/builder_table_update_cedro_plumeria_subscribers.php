<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaSubscribers extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_subscribers', function($table)
        {
            $table->dropColumn('deleted_at');
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_subscribers', function($table)
        {
            $table->timestamp('deleted_at')->nullable();
        });
    }
}
