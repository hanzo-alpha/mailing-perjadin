<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum KategoriAkun: string implements HasLabel, HasColor
{
    case BLU = 'blu';
    case RM = 'rm';


    public function getColor(): string|array|null
    {
        return match ($this) {
            self::BLU => 'primary',
            self::RM => 'secondary',
        };
    }

//    public function getIcon(): ?string
//    {
//        return match ($this) {
//            self::BLU => 'heroicon-s-arrow-up',
//            self::RM => 'heroicon-s-arrow-down',
//        };
//    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::BLU => 'BLU',
            self::RM => 'RM',
        };
    }
}
