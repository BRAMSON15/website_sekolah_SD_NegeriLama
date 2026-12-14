<?php

namespace App\Providers;

use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.guru', function ($view): void {
            if (! Auth::check()) {
                $view->with([
                    'teacherNotifications' => collect(),
                    'teacherNotificationCount' => 0,
                ]);
                return;
            }

            $notifications = Announcement::active()
                ->latest('published_at')
                ->take(5)
                ->get();

            $view->with([
                'teacherNotifications' => $notifications,
                'teacherNotificationCount' => $notifications->count(),
            ]);
        });
    }
}
