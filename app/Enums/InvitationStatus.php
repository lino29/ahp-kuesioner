<?php

namespace App\Enums;

enum InvitationStatus: string
{
    case Pending = 'pending';
    case Opened = 'opened';
    case Completed = 'completed';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Opened => 'Opened',
            self::Completed => 'Completed',
            self::Revoked => 'Revoked',
        };
    }
}
