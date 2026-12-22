<?php

declare(strict_types=1);

namespace InterPort\Motion\Tests;

use Flux\FluxServiceProvider;
use Illuminate\Foundation\Testing\Concerns\InteractsWithViews;
use InterPort\Motion\MotionServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;
use Workbench\App\Providers\WorkbenchServiceProvider;

abstract class TestCase extends BaseTestCase
{
    use InteractsWithViews;

    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class, FluxServiceProvider::class, MotionServiceProvider::class, WorkbenchServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('app.locale', 'es');
    }
}
