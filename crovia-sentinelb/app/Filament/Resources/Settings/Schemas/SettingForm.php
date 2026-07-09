<?php

namespace App\Filament\Resources\Settings\Schemas;

use App\Models\Setting;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Application')
                    ->columns(2)
                    ->schema([
                        TextInput::make('app_name')
                            ->label('Nom application')
                            ->default(Setting::defaults()['app_name'])
                            ->required(),
                        Select::make('default_country_id')
                            ->label('Pays par defaut')
                            ->relationship('country', 'name')
                            ->searchable()
                            ->preload(),
                        Textarea::make('app_description')
                            ->label('Description')
                            ->columnSpanFull(),
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->directory('settings'),
                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->directory('settings'),
                        ColorPicker::make('primary_color')
                            ->label('Couleur principale')
                            ->default(Setting::defaults()['primary_color']),
                        ColorPicker::make('secondary_color')
                            ->label('Couleur secondaire')
                            ->default(Setting::defaults()['secondary_color']),
                    ]),

                Section::make('Support')
                    ->columns(2)
                    ->schema([
                        TextInput::make('support_email')
                            ->label('Email support')
                            ->email(),
                        TextInput::make('support_phone')
                            ->label('Telephone support')
                            ->tel(),
                        Textarea::make('address')
                            ->label('Adresse')
                            ->columnSpanFull(),
                        TextInput::make('whatsapp_number')
                            ->label('WhatsApp')
                            ->tel(),
                    ]),

                Section::make('Reseaux sociaux')
                    ->columns(2)
                    ->schema([
                        TextInput::make('facebook_url')
                            ->label('Facebook')
                            ->url(),
                        TextInput::make('twitter_url')
                            ->label('Twitter')
                            ->url(),
                        TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->url(),
                        TextInput::make('instagram_url')
                            ->label('Instagram')
                            ->url(),
                    ]),

                Section::make('Fonctionnalites')
                    ->columns(2)
                    ->schema([
                        Toggle::make('enable_registration')
                            ->label('Inscription active')
                            ->default(Setting::defaults()['enable_registration']),
                        Toggle::make('enable_sos')
                            ->label('SOS actif')
                            ->default(Setting::defaults()['enable_sos']),
                        Toggle::make('enable_predictions')
                            ->label('Predictions actives')
                            ->default(Setting::defaults()['enable_predictions']),
                        Toggle::make('maintenance_mode')
                            ->label('Mode maintenance')
                            ->default(Setting::defaults()['maintenance_mode']),
                    ]),

                Section::make('Services externes')
                    ->columns(2)
                    ->schema([
                        TextInput::make('smtp_host')
                            ->label('SMTP host'),
                        TextInput::make('smtp_port')
                            ->label('SMTP port'),
                        TextInput::make('smtp_username')
                            ->label('SMTP utilisateur'),
                        TextInput::make('smtp_password')
                            ->label('SMTP mot de passe')
                            ->password(),
                        Select::make('smtp_encryption')
                            ->label('Chiffrement SMTP')
                            ->options([
                                'tls' => 'TLS',
                                'ssl' => 'SSL',
                                'none' => 'Aucun',
                            ]),
                        Textarea::make('google_maps_api_key')
                            ->label('Google Maps API key'),
                        TextInput::make('sms_provider')
                            ->label('Fournisseur SMS'),
                        Textarea::make('sms_api_key')
                            ->label('SMS API key'),
                    ]),
            ]);
    }
}
