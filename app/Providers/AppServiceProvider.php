<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Message;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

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
        Model::preventLazyLoading(app()->environment('local'));

        View::composer(['layouts.navigation', 'layouts.owner-sidebar', 'components.public-layout'], function (ViewContract $view): void {
            $user = auth()->user();

            if ($user === null) {
                $view->with([
                    'unreadNotificationsCount' => 0,
                    'unreadMessagesCount' => 0,
                ]);

                return;
            }

            $unreadMessagesCount = Message::query()
                ->whereNull('read_at')
                ->where('sender_id', '!=', $user->id)
                ->whereHas('conversation', fn ($query) => $query
                    ->where('tenant_id', $user->id)
                    ->orWhere('owner_id', $user->id))
                ->count();

            $view->with([
                'unreadNotificationsCount' => $user->unreadNotifications()->count(),
                'unreadMessagesCount' => $unreadMessagesCount,
            ]);
        });
    }
}
