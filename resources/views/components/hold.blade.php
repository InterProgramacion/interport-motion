@props(['duration' => 900])

<button
    type="button"
    x-data="motionHold({{ (int) $duration }})"
    x-on:pointerdown="start($event)"
    x-on:pointerup="cancel()"
    x-on:pointerleave="cancel(); pressed = false"
    x-on:pointercancel="cancel(); pressed = false"
    x-on:keydown.enter.prevent="$event.repeat || start($event)"
    x-on:keydown.space.prevent="$event.repeat || start($event)"
    x-on:keyup.enter="cancel(); pressed = false"
    x-on:keyup.space.prevent="cancel(); pressed = false"
    x-on:blur="cancel(); pressed = false"
    x-on:contextmenu.prevent
    x-on:click="click()"
    title="{{ __('motion::motion.hold_hint') }}"
    {{ $attributes->class('motion-hold') }}
>
    <span class="motion-hold-fill" aria-hidden="true"></span>
    <span x-show="! armed">{{ $slot }}</span>
    <span x-show="armed" x-cloak role="status">{{ __('motion::motion.hold_again') }}</span>
</button>
