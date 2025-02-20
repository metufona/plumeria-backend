<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaCookie extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_cookie', function($table)
        {
            $table->integer('order')->nullable();
            $table->boolean('active')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_cookie', function($table)
        {
            $table->dropColumn('order');
            $table->dropColumn('active');
        });
    }
}
