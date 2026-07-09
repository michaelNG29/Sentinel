<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\NotificationLog;
use App\Models\Incident;
use App\Models\Report;
use App\Models\SosAlert;
use App\Observers\IncidentObserver;
use App\Observers\ReportObserver;
use App\Observers\SosAlertObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function viewNotification(){
         View::share(
            'notificationCount',
            Schema::hasTable('notification_logs') && Schema::hasColumn('notification_logs', 'is_read')
                ? NotificationLog::where('is_read', false)->count()
                : 0
        );
    }

    public function registerObservers(): void
    {
        Incident::observe(IncidentObserver::class);
        SosAlert::observe(SosAlertObserver::class);
        Report::observe(ReportObserver::class);
    }
       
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
        $this->viewNotification();
        $this->registerObservers();
    }
}
