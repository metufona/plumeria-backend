<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaPrivacyPolicy extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_privacy_policy', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->text('text');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_privacy_policy');
    }
}
