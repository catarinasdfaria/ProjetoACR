<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Atrás do proxy do Render os URLs têm de ser https
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Paginação com o estilo do Bootstrap 5
        Paginator::useBootstrapFive();

        // Permissão "admin": usada em @can('admin') nas views e em middleware('can:admin') nas rotas
        Gate::define('admin', fn (User $user) => (bool) $user->is_admin);
    }
}
