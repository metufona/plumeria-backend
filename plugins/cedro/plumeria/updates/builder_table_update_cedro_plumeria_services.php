<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaServices extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_services', function($table)
        {
            $table->boolean('active')->default(1);
            $table->integer('order')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_services', function($table)
        {
            $table->dropColumn('active');
            $table->dropColumn('order');
        });
    }
}
