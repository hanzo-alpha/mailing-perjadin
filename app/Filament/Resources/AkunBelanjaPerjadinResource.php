<?php

namespace App\Filament\Resources;

use App\Enums\KategoriAkun;
use App\Filament\Resources\AkunBelanjaPerjadinResource\Pages;
use App\Filament\Resources\AkunBelanjaPerjadinResource\RelationManagers;
use App\Models\AkunBelanjaPerjadin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AkunBelanjaPerjadinResource extends Resource
{
    protected static ?string $model = AkunBelanjaPerjadin::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $slug = 'akun-belanja-perjadin';
    protected static ?string $navigationGroup = 'Master';
    protected static ?string $modelLabel = 'Akun Belanja Perjadin';
    protected static ?string $label = 'Akun Belanja Perjadin';
    protected static ?string $pluralModelLabel = 'Akun Belanja Perjadin';
    protected static ?string $navigationLabel = 'Akun Belanja Perjadin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\Grid::make()->schema([
                            Forms\Components\TextInput::make('kode_akun')
                                ->label('Kode Akun')
                                ->required()
                                ->maxLength(255),
                            Forms\Components\ToggleButtons::make('kategori')
                                ->label('Kategori Akun')
                                ->options(KategoriAkun::class)
                                ->inline()
                                ->default(KategoriAkun::BLU),
                        ]),
                        Forms\Components\TextInput::make('deskripsi')
                            ->label('Uraian')
                            ->required()
                            ->columnSpanFull()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('jumlah_pagu')
                            ->hidden()
                            ->dehydrated()
                            ->default(0)
                            ->numeric()
                            ->prefix('Rp. '),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_akun')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kategori')
                    ->searchable()
                    ->badge(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('kategori')
                    ->options(KategoriAkun::class)
                    ->label('Kategori Akun')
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
            'index' => Pages\ManageAkunBelanjaPerjadins::route('/'),
        ];
    }
}
