<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaCardinalNumerals3 extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_cardinal_numerals', function($table)
        {
            $table->string('extra1')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_cardinal_numerals', function($table)
        {
            $table->dropColumn('extra1');
        });
    }
}
