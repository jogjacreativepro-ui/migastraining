<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Submitted = 'submitted';
    case Passed = 'passed';
    case Revision = 'revision';

    public function getLabel(): string
    {
        return match ($this) {
            self::Submitted => 'Menunggu penilaian',
            self::Passed => 'Lulus',
            self::Revision => 'Perlu revisi',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Submitted => 'info',
            self::Passed => 'success',
            self::Revision => 'warning',
        };
    }
}
