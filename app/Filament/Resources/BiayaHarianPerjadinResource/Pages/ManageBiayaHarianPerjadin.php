<?php

namespace App\Filament\Resources\BiayaHarianPerjadinResource\Pages;

use App\Filament\Resources\BiayaHarianPerjadinResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageBiayaHarianPerjadin extends ManageRecords
{
    protected static string $resource = BiayaHarianPerjadinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Biaya Harian')
                ->icon('heroicon-o-plus'),
        ];
    }
}
