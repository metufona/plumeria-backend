<?php

namespace Cedro\SiteSettings;

use Cedro\SiteSettings\Models\SiteSetting;
use System\Classes\PluginBase;

/**
 * Plugin Information File
 *
 * @link https://docs.octobercms.com/3.x/extend/system/plugins.html
 */
class Plugin extends PluginBase
{
    /**
     * pluginDetails about this plugin.
     */
    public function pluginDetails(): array
    {
        return [
            'name' => 'SiteSettings',
            'description' => 'Site general settings',
            'author' => 'Cedro',
            'icon' => 'icon-cog'
        ];
    }

    public function registerSettings(): array
    {
        return [
            'settings' => [
                'label' => 'General',
                'description' => 'cedro.sitesettings::lang.settings.description',
                'category' => 'Plumeria',
                'icon' => 'icon-cog',
                'class' => SiteSetting::class,
                'order' => 100,
                'keywords' => 'general site settings общие настройки сайта',
            ]
        ];
    }

    public function registerMarkupTags(): array
    {
        return [
            'functions' => [
                'siteSetting' => fn(string $setting, mixed $default = '') => SiteSetting::get($setting, $default),
            ],
        ];
    }
}
