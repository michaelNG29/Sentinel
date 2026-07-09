<?php

namespace App\Filament\Support;

use App\Models\City;
use App\Models\Country;
use App\Models\District;
use App\Models\Location;
use App\Models\Region;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Schema;

class LocationFormFields
{
    public static function section(bool $required = false): Section
    {
        return Section::make('Localisation operationnelle')
            ->description('Choisissez un lieu connu ou renseignez une adresse avec une position GPS. La fiche Location sera creee automatiquement.')
            ->columns(2)
            ->schema([
                Select::make('location_id')
                    ->label('Lieu deja enregistre')
                    ->options(fn (): array => self::locationOptions())
                    ->searchable()
                    ->preload()
                    ->helperText('Optionnel: utilisez ce champ seulement si le lieu existe deja.'),

                TextInput::make('location_address')
                    ->label('Adresse ou point de repere')
                    ->placeholder('Ex. Ngousso, face pharmacie centrale')
                    ->maxLength(255)
                    ->helperText('Cette adresse sert a creer automatiquement la localisation si aucun lieu existant n est choisi.'),

                Select::make('location_country_id')
                    ->label('Pays')
                    ->options(fn (): array => self::modelOptions(Country::class, 'countries'))
                    ->searchable()
                    ->preload(),

                Select::make('location_region_id')
                    ->label('Region')
                    ->options(fn (): array => self::modelOptions(Region::class, 'regions'))
                    ->searchable()
                    ->preload(),

                Select::make('location_city_id')
                    ->label('Ville')
                    ->options(fn (): array => self::modelOptions(City::class, 'cities'))
                    ->searchable()
                    ->preload(),

                Select::make('location_district_id')
                    ->label('District')
                    ->options(fn (): array => self::modelOptions(District::class, 'districts'))
                    ->searchable()
                    ->preload(),

                TextInput::make('location_latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->helperText('Remplie automatiquement quand la position GPS est connue.'),

                TextInput::make('location_longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->helperText('Remplie automatiquement quand la position GPS est connue.'),

                Placeholder::make('location_help')
                    ->label('Regle')
                    ->content('Pour les cartes et le routage automatique, une latitude et une longitude sont necessaires. Si l adresse ne peut pas etre geocodee, utilisez un lieu existant ou renseignez la position GPS.')
                    ->columnSpanFull(),
            ]);
    }

    private static function locationOptions(): array
    {
        if (! Schema::hasTable('locations')) {
            return [];
        }

        return Location::query()
            ->latest()
            ->take(300)
            ->get()
            ->mapWithKeys(fn (Location $location): array => [
                $location->getKey() => self::locationLabel($location),
            ])
            ->all();
    }

    private static function locationLabel(Location $location): string
    {
        $parts = collect([
            $location->address,
            $location->district,
            $location->city,
            $location->country,
        ])->filter()->unique()->values();

        return $parts->isNotEmpty()
            ? $parts->implode(' - ')
            : 'Localisation #' . $location->getKey();
    }

    private static function modelOptions(string $model, string $table): array
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'name')) {
            return [];
        }

        return $model::query()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }
}
