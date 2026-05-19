<?php

namespace App\Support;

class PublicAsset
{
    /**
     * Абсолютный URL для файла из public или внешней ссылки.
     */
    public static function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $p = str_replace('\\', '/', trim($path));

        if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://')) {
            return $p;
        }

        $p = ltrim($p, '/');

        if (str_starts_with($p, 'public/')) {
            $p = substr($p, strlen('public/'));
        }

        // Корневой путь: не зависит от APP_URL и корректно работает при смене хоста (localhost / 127.0.0.1).
        return '/'.ltrim($p, '/');
    }
}
