@props(['value'])

{{-- El valor llega ya formateado: moneda y separadores los decide la aplicación. --}}
<span x-data="motionNumber" data-text="{{ $value }}" {{ $attributes->class('motion-number') }}>
    <span class="sr-only">{{ $value }}</span>
    <span x-ref="visual" class="motion-number-visual" aria-hidden="true" wire:ignore>{{ $value }}</span>
</span>
