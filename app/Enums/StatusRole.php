<?php

namespace App\Enums;

enum StatusRole: string
{
    case Intake = 'intake';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Intake => 'Status masuk',
            self::Done => 'Status selesai',
        };
    }
}
