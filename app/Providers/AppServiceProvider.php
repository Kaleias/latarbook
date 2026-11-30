<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Room;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        $this->configureSignInRateLimits();

        // Share the available room count with the header component
        View::composer('components.header', function ($view) {
            $availableRooms = Room::whereDoesntHave('bookings', function ($query) {
                $query->where('status', 'active')
                    ->where('start_time', '<=', now())
                    ->where('end_time', '>=', now());
            })->count();

            $view->with('availableRooms', $availableRooms);
        });

        // Share the department list with every view that has a department dropdown
        View::composer([
            'shared.account',
            'shared.account-tabs.list',
            'shared.account-tabs.new-account-modal',
            'components.booking-modal',
            'components.request-modal',
            'admin.bookings',
        ], function ($view) {
            $view->with('departmentOptions', Department::options());
        });
    }

    /**
     * Limits for the sign-in pages, counted per email address on each network.
     * People who share one office Wi-Fi (one IP address) no longer share a single allowance,
     * and someone who hits the limit sees a message on the form instead of an error page.
     */
    private function configureSignInRateLimits(): void
    {
        $limitFor = function (string $name, int $perMinute): void {
            RateLimiter::for($name, function (Request $request) use ($name, $perMinute) {
                return Limit::perMinute($perMinute)
                    ->by($name.'|'.Str::lower((string) $request->input('email')).'|'.$request->ip())
                    ->response(function (Request $request, array $headers) {
                        return back()
                            ->withInput($request->only('email'))
                            ->withErrors(['email' => 'Too many attempts. Please wait a minute and try again.']);
                    });
            });
        };

        $limitFor('login', 10);
        $limitFor('password-reset', 10);
        $limitFor('password-forgot', 5);
    }
}
