<?php

namespace App\Providers;

use Filament\Tables\Columns\Column;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        static::configureFilament();
        static::configureModel();
        static::configureLocale();
    }

    private static function configureFilament(): void
    {
        Column::configureUsing(function (Column $column): void {
            $column
                ->toggleable()
                ->sortable()
                ->searchable();
        });
    }

    private static function configureModel(): void
    {
        Model::shouldBeStrict(!app()->environment('local'));
        Model::unguard();
    }

    private static function configureLocale(): void
    {
        Number::useLocale('id');
        setlocale(LC_ALL, 'IND');
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
    }
}
