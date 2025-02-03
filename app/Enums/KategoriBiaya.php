<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum KategoriBiaya: string implements HasLabel, HasColor, HasIcon
{
    case DALAM_KOTA = 'dalam_kota';
    case LUAR_KOTA = 'luar_kota';
    case DIKLAT = 'diklat';


    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DALAM_KOTA => 'success',
            self::LUAR_KOTA => 'danger',
            self::DIKLAT => 'primary',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::DALAM_KOTA => 'heroicon-o-check',
            self::LUAR_KOTA => 'heroicon-o-minus',
            self::DIKLAT => 'heroicon-o-home',
        };
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DALAM_KOTA => 'DALAM KOTA',
            self::LUAR_KOTA => 'LUAR KOTA',
            self::DIKLAT => 'DIKLAT',
        };
    }
}
