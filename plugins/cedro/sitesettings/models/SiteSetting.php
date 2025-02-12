<?php namespace Cedro\SiteSettings\Models;

use Model;
use RainLab\Translate\Behaviors\TranslatableModel;
use System\Behaviors\SettingsModel;

/**
 * SiteSetting Model
 *
 * @link https://docs.octobercms.com/3.x/extend/system/models.html
 */
class SiteSetting extends Model
{
    public $implement = [SettingsModel::class, TranslatableModel::class];

    public string $settingsCode = 'cedro_sitesettings_site_settings';

    public string $settingsFields = 'fields.yaml';

    public array $translatable = [
        'address',
        'default_currency',
        'email',
        'facebook',
        'latitude',
        'longitude',
        'phone_number',
        'telegram',
        'whatsapp',
    ];
}
