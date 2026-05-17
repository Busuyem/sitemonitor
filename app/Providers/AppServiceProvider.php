<?php

namespace App\Providers;

use App\Interfaces\MonitorCheckRepositoryInterface;
use App\Interfaces\MonitorRepositoryInterface;
use App\Interfaces\NotificationServiceInterface;
use App\Interfaces\UrlCheckerInterface;
use App\Repositories\MonitorCheckRepository;
use App\Repositories\MonitorRepository;
use App\Services\HttpUrlChecker;
use App\Services\NotificationService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MonitorRepositoryInterface::class => MonitorRepository::class,
        MonitorCheckRepositoryInterface::class => MonitorCheckRepository::class,
        UrlCheckerInterface::class => HttpUrlChecker::class,
        NotificationServiceInterface::class => NotificationService::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
