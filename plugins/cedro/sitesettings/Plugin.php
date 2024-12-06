<?php namespace Cedro\SiteSettings;

use Backend;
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
                'description' => 'Manage general settings.',
                'category' => 'Site',
                'icon' => 'icon-cog',
                'class' => SiteSetting::class,
                'order' => 100,
                'keywords' => 'general site settings',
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
