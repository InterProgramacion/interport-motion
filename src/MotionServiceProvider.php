<?php

declare(strict_types=1);

namespace InterPort\Motion;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class MotionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'motion');

        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'motion');
    }
}
