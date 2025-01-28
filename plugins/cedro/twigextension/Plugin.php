<?php

namespace Cedro\TwigExtension;

use Cedro\TwigExtension\Classes\StringHandler;
use Cedro\TwigExtension\Classes\WebpTwigHandler;
use Event;
use System\Classes\PluginBase;
use Twig\Extra\Intl\IntlExtension;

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
            'name' => 'TwigExtension',
            'description' => 'Twig markup extension',
            'author' => 'Cedro',
            'icon' => 'icon-arrows-alt'
        ];
    }

    public function registerMarkupTags(): array
    {
        return [
            'filters' => [
                'digits' => fn(string $text) => preg_replace('|\D|su', '', $text),
                'webp' => fn(string $uri) => (new WebpTwigHandler(storage_path()))->getWebpPath($uri),
            ],
            'functions' => [
                'hasWebp' => fn(string $uri) => (new WebpTwigHandler(storage_path()))->tryWebp($uri),
                'pluralize' => [StringHandler::class, 'pluralize'],
            ]
        ];
    }
}
