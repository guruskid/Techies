<?php

namespace App\Providers;

use App\Http\Middleware\EnsureRoleIsCurrent;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('viewLogViewer', fn (User $user): bool => $user->isSuperAdmin());

        Event::listen(Login::class, function (Login $event): void {
            if (! $event->user instanceof User || ! request()->hasSession()) {
                return;
            }

            request()->session()->put(
                EnsureRoleIsCurrent::SESSION_KEY,
                $event->user->accessSignature(),
            );
        });
    }
}
