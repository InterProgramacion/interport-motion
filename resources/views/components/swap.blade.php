@props(['on'])

@php($key = $on instanceof \BackedEnum ? $on->value : $on)

<span wire:key="motion-swap-{{ $key }}" {{ $attributes->class('motion-swap') }}>{{ $slot }}</span>
