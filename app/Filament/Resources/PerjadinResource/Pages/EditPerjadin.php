<?php

namespace App\Filament\Resources\PerjadinResource\Pages;

use App\Filament\Resources\PerjadinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPerjadin extends EditRecord
{
    protected static string $resource = PerjadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
