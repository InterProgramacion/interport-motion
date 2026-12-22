<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Transition;
use Livewire\Component;

#[Layout('demo::layout')]
class Demo extends Component
{
    private const STATUSES = ['Abierta', 'En proceso', 'Cerrada'];

    /** @var list<array{id: int, name: string}> */
    public array $items = [
        ['id' => 1, 'name' => 'Laptop Dell 5440'],
        ['id' => 2, 'name' => 'Monitor LG 27"'],
        ['id' => 3, 'name' => 'Escáner Zebra DS2208'],
    ];

    public int $nextId = 4;

    public string $tab = 'general';

    public float $total = 12480.5;

    public string $status = 'Abierta';

    public function add(): void
    {
        array_unshift($this->items, ['id' => $this->nextId, 'name' => 'Equipo nuevo '.$this->nextId]);
        $this->nextId++;
        $this->total += 1375.25;
    }

    public function remove(int $id): void
    {
        $this->items = array_values(array_filter($this->items, fn (array $item): bool => $item['id'] !== $id));
        $this->total = max(0, $this->total - 940.75);
    }

    public function moveLast(): void
    {
        if ($this->items !== []) {
            $this->items[] = array_shift($this->items);
        }
    }

    #[Transition(skip: true)]
    public function sort(): void
    {
        usort($this->items, fn (array $a, array $b): int => strcmp($a['name'], $b['name']));
    }

    public function advance(): void
    {
        $next = (int) array_search($this->status, self::STATUSES, true) + 1;
        $this->status = self::STATUSES[$next % count(self::STATUSES)];
    }

    public function notify(): void
    {
        Flux::toast(text: 'El activo se guardó correctamente.', heading: 'Guardado', variant: 'success');
    }

    public function process(): void
    {
        sleep(3);
    }

    public function render(): View
    {
        return view('demo::livewire.demo');
    }
}
