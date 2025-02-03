<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum StatusPerjadin: string implements HasLabel, HasColor, HasIcon
{
    case BIASA = 'biasa';
    case DPM = 'dpm';


    public function getColor(): string|array|null
    {
        return match ($this) {
            self::BIASA => 'success',
            self::DPM => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::BIASA => 'heroicon-o-check',
            self::DPM => 'heroicon-o-minus',
        };
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::BIASA => 'BIASA',
            self::DPM => 'DPM',
        };
    }
}
