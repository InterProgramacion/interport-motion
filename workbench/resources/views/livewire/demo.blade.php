<div class="space-y-6">
    <section class="relative overflow-hidden rounded-app border border-line bg-white px-6 py-12 text-primary">
        <x-motion::dither />
        <div class="relative">
            <h1 class="text-2xl font-semibold text-ink">Animaciones suaves para Livewire</h1>
            <p class="mt-2 text-ink-muted">Prueba cada una y cambia después a movimiento reducido en tu sistema.</p>
        </div>
    </section>

    <div class="grid gap-6 md:grid-cols-2">
        <section class="space-y-4 rounded-app border border-line bg-white p-5">
            <h2 class="font-medium">Lista</h2>
            <div class="flex flex-wrap gap-2">
                <flux:button size="sm" variant="primary" class="motion-press" wire:click="add">Agregar</flux:button>
                <flux:button size="sm" class="motion-press" wire:click="moveLast">Mover el primero al final</flux:button>
                <flux:button size="sm" wire:click="sort">Ordenar sin animar</flux:button>
            </div>
            <ul class="space-y-2">
                @foreach ($items as $item)
                    <li wire:key="item-{{ $item['id'] }}" wire:transition class="motion-item flex items-center justify-between rounded-app border border-line bg-white px-3 py-2 text-sm">
                        <span>{{ $item['name'] }}</span>
                        <button type="button" class="text-ink-muted hover:text-danger" wire:click="remove({{ $item['id'] }})">Quitar</button>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="space-y-4 rounded-app border border-line bg-white p-5">
            <h2 class="font-medium">Pestañas</h2>
            <x-motion::tabs wire:model.live="tab" :value="$tab" label="Detalle del activo"
                :tabs="['general' => 'General', 'historial' => 'Historial', 'anexos' => 'Anexos']" />
            <div wire:key="panel-{{ $tab }}" class="motion-enter text-sm text-ink-muted" role="tabpanel">
                Contenido de {{ $tab }}, renderizado por Livewire.
            </div>
        </section>

        <section class="space-y-4 rounded-app border border-line bg-white p-5">
            <h2 class="font-medium">Números y estado</h2>
            <p class="text-3xl font-semibold"><x-motion::number :value="'Q '.number_format($total, 2)" data-test="total" /></p>
            <p class="flex items-center gap-3 text-sm">
                <x-motion::swap :on="$status" class="rounded-app bg-primary-soft px-2 py-1 text-primary">{{ $status }}</x-motion::swap>
                <button type="button" class="font-medium text-primary" wire:click="advance">Cambiar estado</button>
            </p>
        </section>

        <section class="space-y-4 rounded-app border border-line bg-white p-5">
            <h2 class="font-medium">Confirmar y procesar</h2>
            <x-motion::hold x-on:motion-held="$wire.remove($wire.items[0]?.id ?? 0)">Eliminar el primero</x-motion::hold>
            <div class="text-sm">
                <button type="button" class="font-medium text-primary" wire:click="process" wire:loading.remove wire:target="process">Procesar</button>
                <x-motion::shimmer wire:loading wire:target="process">Procesando inventario…</x-motion::shimmer>
            </div>
        </section>

        <section class="space-y-4 rounded-app border border-line bg-white p-5 md:col-span-2">
            <h2 class="font-medium">Flux con los tiempos de Motion</h2>
            <div class="flex flex-wrap gap-2">
                <flux:modal.trigger name="demo-modal"><flux:button size="sm">Modal</flux:button></flux:modal.trigger>
                <flux:modal.trigger name="demo-flyout"><flux:button size="sm">Panel lateral</flux:button></flux:modal.trigger>
                <flux:button size="sm" wire:click="notify">Aviso</flux:button>
            </div>
        </section>
    </div>

    <flux:modal name="demo-modal"><p class="py-6">Modal de Flux.</p></flux:modal>
    <flux:modal name="demo-flyout" flyout><p class="py-6">Panel lateral de Flux.</p></flux:modal>
</div>
