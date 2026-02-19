<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class LandingpageUuidHelper
{
    public static function resolveUuid(?string $requestUuid, array $config): string
    {
        $forceNew = (bool) data_get($config, 'force_new_uuid', false);

        if ($forceNew) {
            return (string) Str::uuid();
        }

        return !empty($requestUuid)
            ? $requestUuid
            : (string) Str::uuid();
    }
}
