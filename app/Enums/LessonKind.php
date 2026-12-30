<?php

namespace App\Enums;

enum LessonKind: string
{
    case Reading = 'reading';
    case Video = 'video';
    case Pdf = 'pdf';
    case Presentation = 'presentation';
    case Practical = 'practical';

    public function getLabel(): string
    {
        return match ($this) {
            self::Reading => 'Bacaan',
            self::Video => 'Video',
            self::Pdf => 'Dokumen PDF',
            self::Presentation => 'Presentasi (PPTX)',
            self::Practical => 'Praktik',
        };
    }
}
