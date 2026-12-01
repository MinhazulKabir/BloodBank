<?php

namespace App\Support;

final class BloodGroup
{
    /**
     * Canonical stored blood group codes mapped to display labels.
     *
     * @var array<string, string>
     */
    public const MAP = [
        'Aplus'   => 'A+',
        'Aminus'  => 'A-',
        'Bplus'   => 'B+',
        'Bminus'  => 'B-',
        'ABplus'  => 'AB+',
        'ABminus' => 'AB-',
        'Oplus'   => 'O+',
        'Ominus'  => 'O-',
    ];

    /**
     * All valid stored blood group codes.
     *
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return array_keys(self::MAP);
    }

    /**
     * Options array suitable for select inputs.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return self::MAP;
    }

    /**
     * Convert a stored blood group code (e.g. "Aplus") to its display label ("A+").
     */
    public static function format(?string $code): string
    {
        if ($code === null || $code === '') {
            return '';
        }

        return self::MAP[$code] ?? $code;
    }

    /**
     * Normalize free-text blood group search input (e.g. "a+", "AB-", "o positive")
     * into the canonical database key, or null if not recognized.
     */
    public static function normalizeSearch(?string $term): ?string
    {
        if ($term === null) {
            return null;
        }

        $clean = strtolower(trim($term));
        $clean = str_replace([' ', '_', 'positive', 'negative', 've'], ['', '', 'plus', 'minus', ''], $clean);

        $lookup = [
            'a+' => 'Aplus', 'aplus' => 'Aplus',
            'a-' => 'Aminus', 'aminus' => 'Aminus',
            'b+' => 'Bplus', 'bplus' => 'Bplus',
            'b-' => 'Bminus', 'bminus' => 'Bminus',
            'ab+' => 'ABplus', 'abplus' => 'ABplus',
            'ab-' => 'ABminus', 'abminus' => 'ABminus',
            'o+' => 'Oplus', 'oplus' => 'Oplus',
            'o-' => 'Ominus', 'ominus' => 'Ominus',
        ];

        return $lookup[$clean] ?? null;
    }
}
