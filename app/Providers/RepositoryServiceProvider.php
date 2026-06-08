<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Repository interface to implementation bindings.
     *
     * @var array<class-string, class-string>
     */
    protected array $repositories = [
        \App\Repositories\Contracts\DeviceRepositoryInterface::class => \App\Repositories\DeviceRepository::class,
        \App\Repositories\Contracts\DeviceTypeRepositoryInterface::class => \App\Repositories\DeviceTypeRepository::class,
        \App\Repositories\Contracts\DeviceStatusRepositoryInterface::class => \App\Repositories\DeviceStatusRepository::class,
        \App\Repositories\Contracts\DeviceHistoryRepositoryInterface::class => \App\Repositories\DeviceHistoryRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->repositories as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }
}
