<?php

declare(strict_types=1);

namespace App\Enums;

enum DonorStatus: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Unavailable => 'Unavailable',
        };
    }

    public function isAvailable(): bool
    {
        return $this === self::Available;
    }

    public function badgeClass(): string
    {
        return $this === self::Available ? 'text-bg-success' : 'text-bg-secondary';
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
        return [
            self::Available->value => self::Available->label(),
            self::Unavailable->value => self::Unavailable->label(),
        ];
    }
}
