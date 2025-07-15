<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BiayaHarianPerjadinResource\Pages;
use App\Filament\Resources\BiayaHarianPerjadinResource\RelationManagers;
use App\Models\BiayaHarianPerjadin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use KodePandai\Indonesia\Models\Province;

class BiayaHarianPerjadinResource extends Resource
{
    protected static ?string $model = BiayaHarianPerjadin::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $label = 'Biaya Harian Perjalanan Dinas Dalam Negeri';
    protected static ?string $navigationLabel = 'Biaya Harian Perjadin';
    protected static ?string $pluralLabel = 'Biaya Harian Perjalanan';
    protected static ?string $modelLabel = 'Biaya Harian Perjalanan Dinas Dalam Negeri';
    protected static ?string $navigationGroup = 'Master';

    public static function formBiayaHarianPerjadin(): array
    {
        return [
            Forms\Components\Section::make()->schema([
                Forms\Components\Select::make('provinsi')
                    ->required()
                    ->searchable()
                    ->live()
                    ->autofocus()
                    ->native(false)
                    ->options(Province::pluck('name', 'code'))
                    ->afterStateUpdated(fn(callable $set) => $set('kabupaten', null)),
//                Forms\Components\Select::make('kabupaten')
//                    ->required()
//                    ->searchable()
//                    ->native(false)
//                    ->options(function (callable $get) {
//                        $kab = City::query()
//                            ->where(
//                                'province_code', $get('provinsi'),
//                            );
//
//                        return $kab->clone()->pluck('name', 'code');
//                    }),
                Forms\Components\TextInput::make('satuan')
                    ->required()
                    ->default('OH'),
                Forms\Components\TextInput::make('luar_kota')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('dalam_kota')
                    ->numeric()
                    ->default(0)
                    ->helperText('Tidak lebih dari 8 jam'),
                Forms\Components\TextInput::make('diklat')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('deskripsi')
                    ->maxLength(255)
                    ->nullable()
                    ->columnSpanFull(),
            ])->columns(2)
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(self::formBiayaHarianPerjadin());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('prov.name')
                    ->label('Provinsi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('satuan')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('luar_kota')
                    ->label('Luar Kota')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dalam_kota')
                    ->label('Dalam Kota')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('diklat')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('provinsi')
                    ->relationship('prov', 'name')
                    ->native(false)
                    ->searchable()
                    ->preload()
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBiayaHarianPerjadin::route('/'),
        ];
    }
}
