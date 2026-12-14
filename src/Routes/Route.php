<?php

namespace Tualo\Office\CherryMarkdown\Routes;

use Tualo\Office\Basic\Route as R;
use Tualo\Office\Basic\RouteSecurityHelper;


class Route extends \Tualo\Office\Basic\RouteWrapper
{
    public static function register()
    {
        R::add('/cherry-markdownlib/(?P<file>[\/.\w\d\-]+)', function ($matches) {
            $file = $matches['file'];
            $directory = dirname(__DIR__, 2) . (str_starts_with($file, 'dist/') ? '/lib' : '/src/js');
            $contentTypes = [
                'js' => 'application/javascript',
                'css' => 'text/css',
                'map' => 'application/json',
                'eot' => 'application/vnd.ms-fontobject',
                'svg' => 'image/svg+xml',
                'ttf' => 'font/ttf',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
            ];
            RouteSecurityHelper::serveSecureStaticFile($file, $directory, array_keys($contentTypes), $contentTypes);
            return true;
        }, ['get', 'post'], false);
    }
}
