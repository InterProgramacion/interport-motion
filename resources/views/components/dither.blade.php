@props(['cell' => 4, 'opacity' => 0.18])

<canvas
    x-data="motionDither(@js(['cell' => (int) $cell, 'opacity' => (float) $opacity]))"
    aria-hidden="true"
    wire:ignore
    {{ $attributes->class('motion-dither') }}
></canvas>
