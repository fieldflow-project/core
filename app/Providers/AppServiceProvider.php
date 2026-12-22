<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\TransportRequest;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Trip;
use App\Models\Counterparty;
use App\Models\Contract;
use App\Models\Location;
use App\Models\CargoType;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Gate;
use App\Observers\TransportRequestObserver;
use App\Observers\DriverObserver;
use App\Observers\VehicleObserver;
use App\Observers\TripObserver;
use App\Observers\CounterpartyObserver;
use App\Observers\ContractObserver;
use App\Observers\LocationObserver;
use App\Observers\CargoTypeObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
		TransportRequest::observe(TransportRequestObserver::class);
		Driver::observe(DriverObserver::class);
		Vehicle::observe(VehicleObserver::class);
		Trip::observe(TripObserver::class);
		Counterparty::observe(CounterpartyObserver::class);
		Contract::observe(ContractObserver::class);
		Location::observe(LocationObserver::class);
		CargoType::observe(CargoTypeObserver::class);
		
        Gate::define('view-dashboard', function (User $user): bool {
            return in_array($user->role, [
                UserRole::ADMIN->value,
                UserRole::DISPATCHER->value,
            ], true);
        });
    }
}
