<?php

$css = fn (string $file): string => (string) file_get_contents(dirname(__DIR__)."/resources/css/{$file}.css");

it('solo hace transición de propiedades que no recalculan el diseño', function (string $file) use ($css) {
    preg_match_all('/transition:\s*([^;]+);/', $css($file), $matches);
    $allowed = ['opacity', 'transform', 'scale', 'translate', 'color', 'overlay', 'display', 'none'];

    foreach ($matches[1] as $value) {
        foreach (preg_split('/,(?![^(]*\))/', $value) as $part) {
            expect($allowed)->toContain(explode(' ', trim($part))[0]);
        }
    }

    expect($matches[1])->not->toBeEmpty();
})->with(['motion', 'flux']);

it('atiende el movimiento reducido', function (string $file) use ($css) {
    expect($css($file))->toContain('@media (prefers-reduced-motion: reduce)');
})->with(['motion', 'flux']);

it('mantiene los tiempos entre 120 y 280 ms', function () use ($css) {
    preg_match_all('/--motion-(?:fast|base|slow):\s*(\d+)ms/', $css('motion'), $matches);

    expect($matches[1])->toHaveCount(5)->each->toBeGreaterThanOrEqual(120)
        ->and(max(array_map(intval(...), $matches[1])))->toBeLessThanOrEqual(280);
});

it('mantiene oculto el contenido anterior al cambiar de página', function () use ($css) {
    // "animation: none" en el grupo anula el fill-mode heredado y lo anterior reaparece sobre lo nuevo.
    expect($css('motion'))
        ->not->toMatch('/::view-transition-group\([^)]*\)\s*\{\s*animation:\s*none/')
        ->toMatch('/::view-transition-old\(\.motion-page\)[^}]*animation-fill-mode:\s*both/');
});
