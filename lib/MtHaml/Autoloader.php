<?php

namespace MtHaml;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register([new self, 'autoload']);
    }

    public static function autoload($class)
    {
        if (!str_starts_with($class, 'MtHaml')) {
            return;
        }

        if (file_exists($file = __DIR__ . '/../' . strtr($class, '\\', '/').'.php')) {
            require $file;
        }
    }
}
