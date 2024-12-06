<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaCurrencies extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_currencies', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('code', 4);
            $table->boolean('active')->default(true);
            $table->string('sign', 1)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_currencies');
    }
}
