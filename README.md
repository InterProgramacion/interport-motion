# InterPort Motion

Animaciones de InterPort para Laravel 13, Livewire 4, Alpine y Tailwind CSS 4: suaves, cortas y sin
rebotes. Sin dependencias de JavaScript.

## Instalar

En el `composer.json` del proyecto:

```json
"repositories": [{ "type": "vcs", "url": "https://github.com/InterProgramacion/interport-motion" }]
```

```bash
composer require interport/motion
```

El repositorio es privado: Coolify y GitHub Actions necesitan `COMPOSER_AUTH` con un token de solo lectura.

`resources/css/app.css`, después de Flux:

```css
@import '../../vendor/interport/motion/resources/css/motion.css';
@import '../../vendor/interport/motion/resources/css/flux.css';
@source '../../vendor/interport/motion/resources/views';
```

`resources/js/app.js`:

```js
import motion from '../../vendor/interport/motion/resources/js/motion';

document.addEventListener('alpine:init', () => window.Alpine.plugin(motion));
```

Los colores salen de los tokens del proyecto: `--color-primary`, `--color-danger`, `--color-danger-soft`,
`--color-ink`, `--color-ink-muted`, `--color-line` y `--radius-app`.

## Componentes

```blade
<x-motion::tabs wire:model.live="tab" :value="$tab" label="Detalle" :tabs="['general' => 'General']" />
<div wire:key="panel-{{ $tab }}" class="motion-enter" role="tabpanel">…</div>

<x-motion::number :value="'Q '.number_format($total, 2)" />   {{-- llega ya formateado --}}
<x-motion::swap :on="$status">{{ $status->label() }}</x-motion::swap>
<x-motion::hold x-on:motion-held="$wire.delete({{ $id }})">Eliminar</x-motion::hold>
<x-motion::shimmer wire:loading wire:target="process">Procesando…</x-motion::shimmer>
<div class="relative"><x-motion::dither />…</div>
```

`hold` es una confirmación de la interfaz: la autorización sigue en la Policy.

## Clases

| Clase | Uso |
|---|---|
| `motion-item` + `wire:transition` + `wire:key` | Fila que entra, sale o cambia de lugar |
| `motion-page` + `wire:transition.navigate="page"` | Contenido principal al navegar con `wire:navigate` |
| `motion-enter` + `wire:key` | Contenido que aparece |
| `motion-press` | Respuesta al presionar |

Modal, panel lateral y avisos son los de Flux; `flux.css` solo ajusta sus tiempos.

## Qué tener en cuenta

- Un componente con `wire:transition` anima **toda** actualización de Livewire. Las acciones de filtrar,
  ordenar, paginar o escribir llevan `#[Transition(skip: true)]` o `$this->skipTransition()`.
- Livewire omite la transición si hay un modal o un aviso abierto. El cambio se ve igual, sin animación.
- Con movimiento reducido, `wire:transition` cambia de inmediato y lo demás usa un fundido corto.
- Un navegador sin View Transitions muestra el cambio sin animación.

## Desarrollo

```bash
composer install && npm install
composer demo    # http://localhost:8020
composer test    # Pint + Larastan nivel 7 + Pest
```

Las ideas visuales parten de Motion Primitives, Dither UI, transitions.dev y animations.dev. El código es
propio: no se copió el de ninguna de ellas.
