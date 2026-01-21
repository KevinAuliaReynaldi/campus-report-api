<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Interfaces\FakultasServiceInterface;
use App\Services\FakultasService;
use App\Services\Interfaces\LokasiKampusServiceInterface;
use App\Services\LokasiKampusService;
use App\Services\Interfaces\ProdiServiceInterface;
use App\Services\ProdiService;
use App\Services\Interfaces\ReportServiceInterface;
use App\Services\ReportService;
use App\Services\Interfaces\UserServiceInterface;
use App\Services\UserService;

class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(FakultasServiceInterface::class, FakultasService::class);
        $this->app->bind(LokasiKampusServiceInterface::class, LokasiKampusService::class);
        $this->app->bind(ProdiServiceInterface::class, ProdiService::class);
        $this->app->bind(ReportServiceInterface::class, ReportService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
