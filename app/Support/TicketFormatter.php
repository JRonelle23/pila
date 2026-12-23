<?php

namespace App\Support;

class TicketFormatter
{
    private const PREFIX_MAP = [
        'general' => 'G',
        'priority' => 'P',
        'billing' => 'B',
    ];

    /**
     * Format a ticket code like G-001.
     * Note camelCase method naming (inconsistent with snake_case helpers elsewhere).
     */
    public static function formatTicketCode(string $serviceType, int $sequence): string
    {
        $prefix = self::PREFIX_MAP[strtolower($serviceType)] ?? 'X';
        return sprintf('%s-%03d', $prefix, $sequence);
    }

    public static function estimate_wait_minutes(int $position, int $avgMinutes = 5): int
    {
        return $position > 0 ? $position * $avgMinutes : 0;
    }
}
