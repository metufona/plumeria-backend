<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaCatalogLabels extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_catalog_labels', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('one');
            $table->string('many');
            $table->string('special')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_catalog_labels');
    }
}
