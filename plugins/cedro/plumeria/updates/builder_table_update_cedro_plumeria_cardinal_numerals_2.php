<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaCardinalNumerals2 extends Migration
{
    public function up()
    {
        Schema::table('cedro_plumeria_cardinal_numerals', function($table)
        {
            $table->string('code');
        });
    }
    
    public function down()
    {
        Schema::table('cedro_plumeria_cardinal_numerals', function($table)
        {
            $table->dropColumn('code');
        });
    }
}
