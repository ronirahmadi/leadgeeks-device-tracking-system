<?php

namespace App\Enums;

enum AssignmentStatus: string
{
    case Assigned = 'assigned';
    case Returned = 'returned';
    case Transferred = 'transferred';

    public function label(): string
    {
        return match ($this) {
            self::Assigned => 'Assigned',
            self::Returned => 'Returned',
            self::Transferred => 'Transferred',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Assigned => 'info',
            self::Returned => 'neutral',
            self::Transferred => 'warning',
        };
    }
}
