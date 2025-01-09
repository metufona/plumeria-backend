<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaUsers extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_users', function($table)
        {
            $table->increments('id')->unsigned();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->string('name');
            $table->smallInteger('age');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_users');
    }
}
