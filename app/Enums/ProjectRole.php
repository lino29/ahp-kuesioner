<?php

namespace App\Enums;

enum ProjectRole: string
{
    case Owner = 'owner';
    case Researcher = 'researcher';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner',
            self::Researcher => 'Researcher',
            self::Viewer => 'Viewer',
        };
    }
}
