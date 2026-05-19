<?php

namespace App\Support;

class DeviceDetector
{
    public static function fromUserAgent(?string $userAgent): string
    {
        $ua = strtolower($userAgent ?? '');

        if ($ua === '') {
            return 'pc';
        }

        if (preg_match('/smart-tv|smarttv|googletv|appletv|bravia|hbbtv|netcast|tizen.*tv|webos|viera/i', $ua)) {
            return 'tv';
        }

        if (preg_match('/ipad|tablet|kindle|silk|playbook|(android(?!.*mobile))/i', $ua)) {
            return 'tablet';
        }

        if (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone|blackberry/i', $ua)) {
            return 'mobile';
        }

        return 'pc';
    }
}
