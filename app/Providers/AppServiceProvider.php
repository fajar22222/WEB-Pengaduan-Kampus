<?php

namespace App\Providers;

use App\Models\Pengaduan;
use App\Policies\PengaduanPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('components.pagination');
        Paginator::defaultSimpleView('components.pagination');

        Gate::policy(Pengaduan::class, PengaduanPolicy::class);
    }
}
