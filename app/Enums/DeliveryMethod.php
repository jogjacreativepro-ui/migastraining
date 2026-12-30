<?php

namespace App\Enums;

enum DeliveryMethod: string
{
    case Online = 'online';
    case Offline = 'offline';
    case Hybrid = 'hybrid';

    public function getLabel(): string
    {
        return match ($this) {
            self::Online => 'Daring',
            self::Offline => 'Tatap muka',
            self::Hybrid => 'Hybrid',
        };
    }
}
