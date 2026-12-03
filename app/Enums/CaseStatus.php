<?php

namespace App\Enums;

enum CaseStatus: string
{
    case Open = 'open';
    case Assigned = 'assigned';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public static function active(): array
    {
        return [self::Open->value, self::Assigned->value, self::InProgress->value];
    }

    public function publicLabel(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Assigned => 'Assigned to an officer',
            self::InProgress => 'Being handled',
            self::Resolved => 'Resolved',
            self::Closed => 'Closed',
        };
    }
}