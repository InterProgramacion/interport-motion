<?php

use Livewire\Livewire;
use Workbench\App\Livewire\Demo;
use Workbench\App\Livewire\Detail;

it('agrega, mueve y quita elementos conservando su llave', function () {
    Livewire::test(Demo::class)
        ->call('add')->assertSee('wire:key="item-4"', false)->assertSee('Q 13,855.75')
        ->call('moveLast')->assertSeeInOrder(['Laptop Dell 5440', 'Equipo nuevo 4'])
        ->call('remove', 4)->assertDontSee('Equipo nuevo 4');
});

it('cambia de pestaña y de estado', function () {
    Livewire::test(Demo::class)
        ->set('tab', 'anexos')->assertSee('wire:key="panel-anexos"', false)
        ->call('advance')->assertSee('wire:key="motion-swap-En proceso"', false);
});

it('muestra la página de detalle', function () {
    Livewire::test(Detail::class)->assertOk()->assertSee('Cambio de página');
});
