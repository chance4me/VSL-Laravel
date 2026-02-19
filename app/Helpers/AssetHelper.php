<?php

namespace App\Helpers;

class AssetHelper
{
    public static function getAssetPath(): string
    {
        $host = request()->getHost();
        switch ($host) {
            case 'celestial-connection.com':
                return 'celestial_connection_com';
            default:
                return ''; // Default path if domain is not matched
        }
    }
}

