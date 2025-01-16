<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaServices extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_services', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('type');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('stat_num')->nullable();
            $table->string('stat_text')->nullable();
            $table->string('link')->nullable();
            $table->string('button_label')->nullable();
            $table->string('object1_name')->nullable();
            $table->string('object1_price')->nullable();
            $table->string('object2_name')->nullable();
            $table->string('object2_price')->nullable();
            $table->string('object3_name')->nullable();
            $table->string('object3_price')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_services');
    }
}
