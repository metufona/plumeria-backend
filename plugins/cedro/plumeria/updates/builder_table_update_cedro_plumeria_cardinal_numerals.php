<?php namespace Cedro\Plumeria\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateCedroPlumeriaCardinalNumerals extends Migration
{
    public function up()
    {
        Schema::rename('cedro_plumeria_catalog_labels', 'cedro_plumeria_cardinal_numerals');
    }
    
    public function down()
    {
        Schema::rename('cedro_plumeria_cardinal_numerals', 'cedro_plumeria_catalog_labels');
    }
}
