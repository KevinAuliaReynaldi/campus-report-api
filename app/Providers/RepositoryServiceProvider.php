<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\FakultasRepositoryInterface;
use App\Repositories\FakultasRepository;
use App\Repositories\Interfaces\LokasiKampusRepositoryInterface;
use App\Repositories\LokasiKampusRepository;
use App\Repositories\Interfaces\ProdiRepositoryInterface;
use App\Repositories\ProdiRepository;
use App\Repositories\Interfaces\ReportRepositoryInterface;
use App\Repositories\ReportRepository;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\UserRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(FakultasRepositoryInterface::class, FakultasRepository::class);
        $this->app->bind(LokasiKampusRepositoryInterface::class, LokasiKampusRepository::class);
        $this->app->bind(ProdiRepositoryInterface::class, ProdiRepository::class);
        $this->app->bind(ReportRepositoryInterface::class, ReportRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
