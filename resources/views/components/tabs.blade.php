@props(['tabs', 'value' => null, 'label' => null])

<div
    x-data="motionTabs(@js($value === null ? null : (string) $value))"
    x-modelable="value"
    x-on:keydown="move($event)"
    role="tablist"
    @if ($label) aria-label="{{ $label }}" @endif
    {{ $attributes->class('motion-tabs') }}
>
    @foreach ($tabs as $name => $text)
        <button
            type="button"
            role="tab"
            class="motion-tab"
            data-tab="{{ $name }}"
            x-on:click="value = $el.dataset.tab"
            x-bind:aria-selected="(value === $el.dataset.tab).toString()"
            x-bind:tabindex="value === $el.dataset.tab ? 0 : -1"
        >{{ $text }}</button>
    @endforeach

    <span x-ref="indicator" class="motion-tabs-indicator" aria-hidden="true" wire:ignore></span>
</div>
