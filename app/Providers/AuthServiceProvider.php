<?php

namespace App\Providers;

// Add these use statements:
use App\Models\User;
use Illuminate\Support\Facades\Gate;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define the Gate
        Gate::define('view-admin-panel', function (User $user) {
            // Check if the user's is_admin column is true (1)
            return (bool) $user->is_admin;
        });
    }
}
