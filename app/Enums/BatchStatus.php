<?php

namespace App\Enums;

enum BatchStatus: string
{
    case Proposed = 'proposed';
    case Confirmed = 'confirmed';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Proposed => 'Usulan',
            self::Confirmed => 'Dikonfirmasi',
            self::Closed => 'Ditutup',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Proposed => 'warning',
            self::Confirmed => 'success',
            self::Closed => 'gray',
        };
    }
}
