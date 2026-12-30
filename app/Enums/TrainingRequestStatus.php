<?php

namespace App\Enums;

enum TrainingRequestStatus: string
{
    case New = 'new';
    case InReview = 'in_review';
    case Contacted = 'contacted';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Baru',
            self::InReview => 'Sedang ditinjau',
            self::Contacted => 'Sudah dihubungi',
            self::Closed => 'Selesai',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::InReview => 'warning',
            self::Contacted => 'primary',
            self::Closed => 'success',
        };
    }
}
