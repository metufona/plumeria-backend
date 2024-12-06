<?php namespace Cedro\SiteSettings\Models;

use Model;
use System\Behaviors\SettingsModel;

/**
 * SiteSetting Model
 *
 * @link https://docs.octobercms.com/3.x/extend/system/models.html
 */
class SiteSetting extends Model
{
    public $implement = [SettingsModel::class];

    public string $settingsCode = 'cedro_sitesettings_site_settings';

    public string $settingsFields = 'fields.yaml';
}
