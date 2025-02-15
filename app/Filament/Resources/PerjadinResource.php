<?php

namespace App\Filament\Resources;

use App\Enums\KategoriBiaya;
use App\Enums\StatusPerjadin;
use App\Filament\Resources\PerjadinResource\Pages;
use App\Filament\Resources\PerjadinResource\RelationManagers;
use App\Models\BiayaHarianPerjadin;
use App\Models\Perjadin;
use App\Supports\DateHelper;
use App\Supports\Helpers;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use KodePandai\Indonesia\Models\City;
use KodePandai\Indonesia\Models\Province;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class PerjadinResource extends Resource
{
    protected static ?string $model = Perjadin::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';
    protected static ?string $activeNavigationIcon = 'heroicon-s-paper-airplane';
    protected static ?string $label = 'Perjadin';
    protected static ?string $pluralModelLabel = 'Perjalanan Dinas Dalam Negeri';
    protected static ?string $pluralLabel = 'Perjadin';
    protected static ?string $navigationLabel = 'Hitung Perjadin';
    protected static ?string $slug = 'perjadin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\TextInput::make('uuid_perjadin')
                        ->maxLength(255)
                        ->hidden()
                        ->dehydrated()
                        ->default(\Str::uuid()->toString()),
                    Forms\Components\TextInput::make('no_kuitansi')
                        ->label('No. Kuitansi')
                        ->required()
                        ->default(Helpers::generateKodeBarang())
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\TextInput::make('no_surat_tugas')
                        ->label('No. Surat Tugas')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\DatePicker::make('tgl_surat_tugas')
                        ->label('Tanggal Surat Tugas')
                        ->required()
                        ->default(now())
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d'),
                    Forms\Components\Select::make('status_perjadin')
                        ->options(StatusPerjadin::class)
                        ->enum(StatusPerjadin::class),
                    Forms\Components\TextInput::make('tujuan_dinas')
                        ->label('Uraian Kegiatan')
                        ->required()
                        ->columnSpanFull()
                        ->maxLength(255),
                    Forms\Components\Select::make('pegawai_id')
                        ->relationship('pegawai', 'nama_pegawai')
                        ->searchable()
                        ->preload()
                        ->optionsLimit(25)
                        ->createOptionForm(PegawaiResource::formPegawai()),
                    Forms\Components\DatePicker::make('start_dinas')
                        ->label('Mulai Dinas')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d')
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn(callable $set, $state) => $set('tgl_pergi', $state)),
                    Forms\Components\DatePicker::make('end_dinas')
                        ->label('Selesai Dinas')
                        ->required()
                        ->displayFormat('d/m/Y')
                        ->format('Y-m-d')
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $date1 = Carbon::parse($state);
                            $date2 = Carbon::parse($get('start_dinas'));
                            $selisih = DateHelper::hitungSelisihHari($date1, $date2);
                            $set('jumlah_hari', $selisih);
                            $set('tgl_pulang', $state);
                        }),
                    Forms\Components\Select::make('provinsi')
                        ->required()
                        ->searchable()
                        ->live(onBlur: true)
                        ->native(false)
                        ->options(Province::pluck('name', 'code'))
                        ->afterStateUpdated(fn($state, callable $set) => $set('kabupaten', null)),
                    Forms\Components\Select::make('kabupaten')
                        ->required()
                        ->searchable()
                        ->live()
                        ->native(false)
                        ->options(function (callable $get) {
                            $kab = City::query()
                                ->where(
                                    'province_code', $get('provinsi'),
                                );

                            return $kab->clone()->pluck('name', 'code');
                        }),
                    Forms\Components\DatePicker::make('tgl_pergi')
                        ->label('Boarding Pass Pergi')
                        ->required()
                        ->format('Y-m-d')
                        ->displayFormat('d/m/Y'),
                    Forms\Components\DatePicker::make('tgl_pulang')
                        ->label('Boarding Pass Pulang')
                        ->required()
                        ->format('Y-m-d')
                        ->displayFormat('d/m/Y'),
                    Forms\Components\TextInput::make('biaya_transportasi')
                        ->numeric()
                        ->default(0),
                    Forms\Components\TextInput::make('biaya_tiket')
                        ->numeric()
                        ->default(0),
                    Forms\Components\TextInput::make('biaya_penginapan')
                        ->numeric()
                        ->live(onBlur: true)
                        ->default(0)
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $biayaTransportasi = $get('biaya_transportasi');
                            $biayaTiket = $get('biaya_tiket');
                            $biayaPenginapan = $state;

                            $totalBiaya = $biayaTransportasi + $biayaTiket + $biayaPenginapan;

                            $set('jumlah', $totalBiaya);
                        }),
                    Forms\Components\TextInput::make('jumlah_hari')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\Select::make('kategori_biaya')
                        ->searchable()
                        ->options(KategoriBiaya::class)
                        ->live(onBlur: true)
                        ->required()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            $provinsi = (null !== $get('provinsi')) ? $get('provinsi') : null;
                            $kabupaten = (null !== $get('kabupaten')) ? $get('kabupaten') : null;
                            $jumlahBiaya = $get('jumlah');
                            $jumHari = $get('jumlah_hari');
                            $biayaId = BiayaHarianPerjadin::where('provinsi', $provinsi)->first();

                            $harga = match ($state) {
                                'dalam_kota' => $biayaId->dalam_kota,
                                'luar_kota' => $biayaId->luar_kota,
                                'diklat' => $biayaId->diklat
                            };

                            $totalHarga = ($jumHari * $harga) + $jumlahBiaya;

                            $set('total', $totalHarga);


                        }),
                    Forms\Components\TextInput::make('jumlah')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\TextInput::make('total')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\Placeholder::make('terbilang')
                        ->columnSpanFull()
                        ->hidden()
                        ->dehydrated()
                        ->content(fn(callable $get) => terbilang($get('total'))),
                ])->columns(2)
            ]);
    }

    public static function infolist(Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist->schema([
            Group::make()->schema([
                Section::make('Data Perjadin')
                    ->schema([
                        TextEntry::make('uuid_perjadin')
                            ->label('UUID')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('no_kuitansi')
                            ->label('No. Kuitansi')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('pegawai.nama_pegawai')
                            ->label('Nama Pegawai')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('no_surat_tugas')
                            ->label('No. Surat Tugas')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('tgl_surat_tugas')
                            ->label('Tgl Surat Tugas')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->date('d M Y'),
                        TextEntry::make('start_dinas')
                            ->label('Mulai Dinas')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->date('d M Y'),
                        TextEntry::make('end_dinas')
                            ->label('Akhir Dinas')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->date('d M Y'),
                        TextEntry::make('tujuan_dinas')
                            ->label('Kegiatan')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('prov.name')
                            ->label('Provinsi')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('kab.name')
                            ->label('Kabupaten/Kota')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold),
                        TextEntry::make('tgl_pergi')
                            ->label('Boarding Pass Pergi')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->date('d M Y'),
                        TextEntry::make('tgl_pulang')
                            ->label('Boarding Pass Pulang')
                            ->color('primary')
                            ->weight(FontWeight::SemiBold)
                            ->date('d M Y'),

                    ])->columns(2),
            ])->columnSpan(2),

            Group::make()->schema([
                Section::make('Informasi Biaya')->schema([
                    TextEntry::make('biaya_transportasi')
                        ->label('Biaya Transportasi')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('biayaHarianPerjadin.dalam_kota')
                        ->label('Biaya Dalam Kota')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('biaya_tiket')
                        ->label('Biaya Tiket')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('biaya_penginapan')
                        ->label('Biaya Penginapan')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('biayaHarianPerjadin.dalam_kota')
                        ->label('Biaya Harian')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold)
                        ->badge(),
                    TextEntry::make('jumlah_hari')
                        ->label('Hari')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('jumlah')
                        ->label('Jumlah ')
                        ->color('primary')
                        ->numeric()
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('total')
                        ->label('Total')
                        ->color('primary')
                        ->numeric()
                        ->weight(FontWeight::SemiBold),
                    TextEntry::make('kategori_biaya')
                        ->label('Kategori Biaya')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold)
                        ->badge(),
                    TextEntry::make('kategori_biaya')
                        ->label('Kategori Biaya')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold)
                        ->badge(),
                    TextEntry::make('status_perjadin')
                        ->label('Status Perjadin')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold)
                        ->badge(),
                    TextEntry::make('terbilang')
                        ->label('Terbilang')
                        ->color('primary')
                        ->weight(FontWeight::SemiBold)
                        ->badge()
                        ->columnSpanFull(),
                ])->columns(2),
            ])->columns(1),

        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('uuid_perjadin')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('no_kuitansi')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('no_surat_tugas')
                    ->searchable()
                    ->formatStateUsing(function ($record) {
                        return $record->no_surat_tugas.' TAHUN '.$record->tgl_surat_tugas->year.' '.
                            $record->tgl_surat_tugas->format('d M Y');
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('tgl_surat_tugas')
                    ->searchable()
                    ->date('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('start_dinas')
                    ->label('Jadwal Dinas')
                    ->date('d/m/Y')
                    ->sortable()
                    ->alignCenter()
                    ->formatStateUsing(function ($record) {
                        return $record->start_dinas->day.' - '.$record->end_dinas->day.' '.
                            $record->end_dinas->monthName.' '.$record->end_dinas->year.' | '.
                            $record->kab->name;
                    })
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('tujuan_dinas')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('end_dinas')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('prov.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('kab.name')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('pegawai.nama_pegawai')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('tgl_pergi')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('tgl_pulang')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_transportasi')
                    ->label('Biaya Transportasi')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_tiket')
                    ->label('Biaya Tiket')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('biaya_penginapan')
                    ->label('Biaya Penginapan')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('jumlah_hari')
                    ->label('Hari')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah Biaya')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('total')
                    ->money(currency: 'IDR', locale: 'id')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('status_perjadin')
                    ->label('Status')
                    ->alignCenter()
                    ->searchable()
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_perjadin')
                    ->options(StatusPerjadin::class)
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('cetak')
                    ->label('Cetak Rincian')
                    ->color('info')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn(Model $record) => route('rincian-biaya', ['id' => $record, 'm' => self::$model]))
                    ->openUrlInNewTab(),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ]),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    ExportBulkAction::make('export'),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPerjadins::route('/'),
            'create' => Pages\CreatePerjadin::route('/create'),
            'edit' => Pages\EditPerjadin::route('/{record}/edit'),
            'view' => Pages\ViewPerjadins::route('/{record}/view'),
        ];
    }
}
