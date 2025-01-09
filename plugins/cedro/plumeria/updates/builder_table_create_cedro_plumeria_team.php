<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaTeam extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_team', function($table)
        {
            $table->increments('id')->unsigned();
            $table->text('name');
            $table->text('position');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_team');
    }
}
