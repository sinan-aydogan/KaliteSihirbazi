<?php

namespace App\Providers;

use App\Models\User;
use App\Registers\RegisterRepository;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Registers are audited like every other module
        foreach (app(RegisterRepository::class)->all() as $register) {
            config(['audit.models.'.$register->model() => [
                'alias' => $register->key(),
                'label' => $register->singular(),
                'module' => $register->module(),
            ]]);
        }

        // Last sign-in time, shown in user management
        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });
    }
}
