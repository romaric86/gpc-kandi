<?php

namespace App\Enums;

enum NiveauAlerteEnum: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case URGENT = 'urgent';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Information',
            self::WARNING => 'Avertissement',
            self::URGENT => 'Urgent',
            self::CRITICAL => 'Critique',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::INFO => 'info',
            self::WARNING => 'warning',
            self::URGENT => 'danger',
            self::CRITICAL => 'danger',
        };
    }
}

