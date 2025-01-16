<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaSubscribers extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_subscribers', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('email');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_subscribers');
    }
}
