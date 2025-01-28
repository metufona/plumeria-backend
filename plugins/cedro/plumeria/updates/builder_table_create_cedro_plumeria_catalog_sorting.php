<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaCatalogSorting extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_catalog_sorting', function($table)
        {
            $table->increments('id')->unsigned();
            $table->boolean('active')->default(true);
            $table->string('label');
            $table->string('code');
            $table->integer('order')->default(10);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_catalog_sorting');
    }
}
