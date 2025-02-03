<?php

namespace App\Filament\Resources\PerjadinResource\Pages;

use App\Filament\Resources\PerjadinResource;
use App\Models\BiayaHarianPerjadin;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\View\View;
use PrintFilament\Print\Infolists\Components\PrintComponent;

class CreatePerjadin extends CreateRecord
{
    protected static string $resource = PerjadinResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['uuid_perjadin'] = \Str::uuid()->toString();
        $data['biaya_harian_perjadin_id'] = BiayaHarianPerjadin::where('provinsi', $data['provinsi'])->first()->id;
        $data['terbilang'] ??= terbilang($data['total']);

        return $data;
    }
}
