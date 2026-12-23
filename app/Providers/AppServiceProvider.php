<?php

namespace App\Providers;

use App\Models\Creature;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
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
        Model::preventLazyLoading(true);

        Gate::define('manage-tracker', function (User $user) {
            return $user->isMaster();
        });

        Gate::define('end-turn', function (User $user, ?Creature $creature) {
            if ($user->isMaster()) {
                return true;
            }

            return $creature !== null && $creature->owner_user_id === $user->id;
        });
    }
}
