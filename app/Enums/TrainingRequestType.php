<?php

namespace App\Enums;

enum TrainingRequestType: string
{
    case Public = 'public';
    case InHouse = 'inhouse';
    case GuestLecture = 'guest-lecture';

    public function getLabel(): string
    {
        return match ($this) {
            self::Public => 'Public Training',
            self::InHouse => 'In-House Training',
            self::GuestLecture => 'Guest Lecture',
        };
    }
}
