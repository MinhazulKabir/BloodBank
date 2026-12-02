<?php

declare(strict_types=1);

namespace App\Enums;

enum BloodGroup: string
{
    case APlus = 'Aplus';
    case AMinus = 'Aminus';
    case BPlus = 'Bplus';
    case BMinus = 'Bminus';
    case ABPlus = 'ABplus';
    case ABMinus = 'ABminus';
    case OPlus = 'Oplus';
    case OMinus = 'Ominus';

    public function label(): string
    {
        return match ($this) {
            self::APlus => 'A+',
            self::AMinus => 'A-',
            self::BPlus => 'B+',
            self::BMinus => 'B-',
            self::ABPlus => 'AB+',
            self::ABMinus => 'AB-',
            self::OPlus => 'O+',
            self::OMinus => 'O-',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public static function format(self|string|null $group): string
    {
        if ($group instanceof self) {
            return $group->label();
        }

        if ($group === null || $group === '') {
            return '';
        }

        return self::tryFrom($group)?->label() ?? $group;
    }

    /**
     * Normalize free-text blood group search terms (e.g. "o+", "AB negative") into an enum case.
     */
    public static function fromSearch(?string $term): ?self
    {
        if ($term === null) {
            return null;
        }

        $clean = strtolower(trim($term));
        $clean = str_replace([' ', '_', 'positive', 'negative', 've'], ['', '', 'plus', 'minus', ''], $clean);

        return match ($clean) {
            'a+', 'aplus' => self::APlus,
            'a-', 'aminus' => self::AMinus,
            'b+', 'bplus' => self::BPlus,
            'b-', 'bminus' => self::BMinus,
            'ab+', 'abplus' => self::ABPlus,
            'ab-', 'abminus' => self::ABMinus,
            'o+', 'oplus' => self::OPlus,
            'o-', 'ominus' => self::OMinus,
            default => null,
        };
    }
}
