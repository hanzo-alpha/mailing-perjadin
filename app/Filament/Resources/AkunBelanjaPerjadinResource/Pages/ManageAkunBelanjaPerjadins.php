<?php

namespace App\Filament\Resources\AkunBelanjaPerjadinResource\Pages;

use App\Filament\Resources\AkunBelanjaPerjadinResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageAkunBelanjaPerjadins extends ManageRecords
{
    protected static string $resource = AkunBelanjaPerjadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
