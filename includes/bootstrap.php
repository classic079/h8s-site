<?php
/**
 * Load secrets from the environment or includes/secrets.php.
 * Environment variables win. The secrets file is gitignored.
 */

function h8s_secret($key, $default = '') {
    static $file = null;

    if ($file === null) {
        $file = [];
        $path = __DIR__ . '/secrets.php';
        if (is_file($path)) {
            $loaded = require $path;
            if (is_array($loaded)) {
                $file = $loaded;
            }
        }
    }

    $env = getenv($key);
    if ($env !== false && $env !== '') {
        return $env;
    }

    if (isset($file[$key]) && $file[$key] !== '') {
        return (string) $file[$key];
    }

    return $default;
}
