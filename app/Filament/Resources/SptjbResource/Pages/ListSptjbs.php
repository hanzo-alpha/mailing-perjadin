<?php

namespace App\Filament\Resources\SptjbResource\Pages;

use App\Filament\Resources\SptjbResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSptjbs extends ListRecords
{
    protected static string $resource = SptjbResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
