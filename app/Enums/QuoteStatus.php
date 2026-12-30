<?php

namespace App\Enums;

enum QuoteStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Replied = 'replied';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Novo',
            self::InProgress => 'Em análise',
            self::Replied => 'Respondido',
            self::Accepted => 'Aceite',
            self::Rejected => 'Recusado',
            self::Expired => 'Expirado',
        };
    }
}
