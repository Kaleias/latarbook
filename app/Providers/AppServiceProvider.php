<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Room;
use Illuminate\Support\Facades\View;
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
}
