<?php

use Illuminate\Support\Facades\Route;
use Workbench\App\Livewire\Demo;
use Workbench\App\Livewire\Detail;

Route::get('/', Demo::class)->name('demo');
Route::get('/detalle', Detail::class)->name('demo.detail');

Route::get('/demo-assets/{file}', fn (string $file) => response()->file(
    dirname(__DIR__).'/public/build/'.$file,
    ['Content-Type' => str_ends_with($file, '.css') ? 'text/css' : 'text/javascript'],
))->where('file', 'demo\.(css|js)');
