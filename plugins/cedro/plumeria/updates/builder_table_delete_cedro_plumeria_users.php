<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteCedroPlumeriaUsers extends Migration
{
    public function up()
    {
        Schema::dropIfExists('cedro_plumeria_users');
    }
    
    public function down()
    {
        Schema::create('cedro_plumeria_users', function($table)
        {
            $table->increments('id');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->string('name', 255);
            $table->smallInteger('age');
            $table->boolean('active')->default(1);
            $table->integer('sort')->default(10);
        });
    }
}
