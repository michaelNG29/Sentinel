<?php

namespace App\Filament\Pages;

use BackedEnum;
use UnitEnum;
use Filament\Pages\Page;

class Documentation extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Documentation';

    protected static string|UnitEnum|null $navigationGroup = 'System parameter';

    protected static ?int $navigationSort = 99;

    protected string $view =
        'filament.pages.documentation';
}