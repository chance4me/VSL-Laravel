<?php

namespace App\Helpers;

use Arr;

class DoubleAHelper
{
    private const PREFILL_DATA = [
        'fname',
        'lname',
        'dob',
        'tob',
        'zodiac',
        'gender',
        'pob',
        'concern',
        'email'
    ];

    public static function isDoubleA(array $config): bool
    {
        return ($config['tracker'] ?? 'binom') === 'redtrack';
    }

    public static function getClickId(array $parameters): string|null
    {
        $clickId = $parameters['click_id'] ?? null;
        return $clickId === null ? null : ('B_' . $clickId);
    }

    public static function getPrefillData(array $parameters): array
    {
        $prefillData = Arr::only($parameters, self::PREFILL_DATA);
        return [
            'fname'   => self::filterPlaceholder(self::simplify($prefillData['fname'] ?? null)),
            'lname'   => self::filterPlaceholder(self::simplify($prefillData['lname'] ?? null)),
            'dob'     => self::filterPlaceholder($prefillData['dob'] ?? null),
            'tob'     => self::filterPlaceholder($prefillData['tob'] ?? null),
            'zodiac'  => self::filterPlaceholder(self::simplify($prefillData['zodiac'] ?? null)),
            'gender'  => self::filterPlaceholder(self::simplify($prefillData['gender'] ?? null)),
            'pob'     => self::filterPlaceholder(self::simplify($prefillData['pob'] ?? null)),
            'concern' => self::filterPlaceholder(self::simplify($prefillData['concern'] ?? null)),
            'email'   => self::filterPlaceholder(self::simplify($prefillData['email'] ?? null)),
        ];
    }

    private static function simplify(?string $text): string|null
    {
        if ($text === null) {
            return null;
        }

        return self::isEncoded($text) === false ? $text : base64_decode($text);
    }


    private static function isEncoded(string $string)
    {
        if (strlen($string) % 4 !== 0) {
            return false;
        }

        if (!preg_match('/^[A-Za-z0-9+\/=]+$/', $string)) {
            return false;
        }

        $decoded = base64_decode($string, true);
        if ($decoded === false) {
            return false;
        }

        if (base64_encode($decoded) !== $string) {
            return false;
        }

        // Optionally, you can check if the decoded content is valid ASCII
        // To avoid binary strings being considered valid base64 strings
        // This line ensures that the decoded string only contains printable characters
        if (preg_match('/[^\x20-\x7E\t\r\n]/', $decoded)) {
            return false;
        }

        return true;
    }
    private static function filterPlaceholder(?string $value): ?string
    {
        return (preg_match('/^{[^}]+}$/', (string) $value)) ? null : $value;
    }
}

