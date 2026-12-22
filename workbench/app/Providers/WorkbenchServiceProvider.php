<?php

declare(strict_types=1);

namespace Workbench\App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Workbench\App\Livewire\Demo;
use Workbench\App\Livewire\Detail;

class WorkbenchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'demo');

        Livewire::component('demo', Demo::class);
        Livewire::component('demo-detail', Detail::class);
    }
}
