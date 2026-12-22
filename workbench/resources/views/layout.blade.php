<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InterPort Motion</title>
    <link rel="stylesheet" href="/demo-assets/demo.css">
    <script type="module" src="/demo-assets/demo.js"></script>
</head>
<body class="min-h-dvh bg-surface text-ink antialiased">
    <header class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-5xl items-center gap-6 px-6 py-4">
            <span class="font-semibold">InterPort Motion</span>
            <nav class="flex gap-4 text-sm text-ink-muted">
                <a href="/" wire:navigate class="hover:text-ink">Componentes</a>
                <a href="/detalle" wire:navigate class="hover:text-ink">Cambio de página</a>
            </nav>
        </div>
    </header>
    <main wire:transition.navigate="page" class="motion-page mx-auto max-w-5xl px-6 py-8">{{ $slot }}</main>
    @persist('toast') <flux:toast /> @endpersist
    @fluxScripts
</body>
</html>
