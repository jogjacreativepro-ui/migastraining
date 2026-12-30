<?php

namespace App\Enums;

enum AssessmentKind: string
{
    case Quiz = 'quiz';
    case Exam = 'exam';
    case Practical = 'practical';

    public function getLabel(): string
    {
        return match ($this) {
            self::Quiz => 'Kuis',
            self::Exam => 'Ujian',
            self::Practical => 'Praktik',
        };
    }
}
