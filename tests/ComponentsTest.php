<?php

use Illuminate\Support\Facades\App;

it('marca la pestaña inicial y describe la lista', function () {
    $this->blade('<x-motion::tabs :tabs="$tabs" value="b" label="Detalle" />', ['tabs' => ['a' => 'Uno', 'b' => 'Dos']])
        ->assertSee('role="tablist"', false)
        ->assertSee('aria-label="Detalle"', false)
        ->assertSee('data-tab="b"', false)
        ->assertSeeInOrder(['Uno', 'Dos']);
});

it('escapa los textos y los nombres de las pestañas', function () {
    $this->blade('<x-motion::tabs :tabs="$tabs" :value="$value" />', [
        'tabs' => ['"><script>' => '<script>alert(1)</script>'],
        'value' => "'); alert(1); ('",
    ])->assertDontSee('<script>', false)->assertDontSee("'); alert(1)", false);
});

it('entrega el número como texto legible para lectores de pantalla', function () {
    $this->blade('<x-motion::number value="Q 1,250.00" class="extra" />')
        ->assertSee('data-text="Q 1,250.00"', false)
        ->assertSee('<span class="sr-only">Q 1,250.00</span>', false)
        ->assertSee('motion-number extra', false);
});

it('traduce la ayuda de mantener para confirmar', function (string $locale, string $text) {
    App::setLocale($locale);

    $this->blade('<x-motion::hold :duration="1200">Eliminar</x-motion::hold>')
        ->assertSee('motionHold(1200)', false)
        ->assertSee($text)
        ->assertSee('Eliminar');
})->with([['es', 'Mantén presionado para confirmar'], ['en', 'Hold to confirm']]);

it('cambia la llave cuando cambia el valor', function () {
    $this->blade('<x-motion::swap on="cerrada">Cerrada</x-motion::swap>')->assertSee('wire:key="motion-swap-cerrada"', false);
});

it('oculta la textura a lectores de pantalla y la protege de Livewire', function () {
    $this->blade('<x-motion::dither />')->assertSee('aria-hidden="true"', false)->assertSee('wire:ignore', false);
});
