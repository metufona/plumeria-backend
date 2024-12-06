<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateCedroPlumeriaFaq extends Migration
{
    public function up()
    {
        Schema::create('cedro_plumeria_faq', function($table)
        {
            $table->increments('id')->unsigned();
            $table->timestamp('deleted_at')->nullable();
            $table->string('question');
            $table->text('answer');
            $table->boolean('active')->default(true);
            $table->integer('order')->default(100);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('cedro_plumeria_faq');
    }
}
