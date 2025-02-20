<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaCookie extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_cookie', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('title')->nullable();
            $table->text('text')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_cookie');
    }
}
