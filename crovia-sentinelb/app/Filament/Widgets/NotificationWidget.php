<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Auth;

class NotificationWidget extends Widget
{
    protected string $view = 'filament.widgets.notification-widget';

    protected int|string|array $columnSpan = 1;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole([
            'super_admin',
            'national_admin',
            'regional_admin',
        ]) ?? false;
    }

    public function getNotifications()
    {
        return NotificationLog::latest('created_at')
            ->limit(5)
            ->get();
    }
}
