<?php

namespace App\Providers;

use App\Http\Middleware\EnsureRoleIsCurrent;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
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
        /*
         * Some shared MySQL/MariaDB hosts still cap index keys at 1000 bytes.
         * With utf8mb4 a 255-character column needs 1020 bytes, so indexed
         * strings default to 191 characters (764 bytes) to stay under it.
         */
        Schema::defaultStringLength(191);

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
