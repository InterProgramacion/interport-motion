<?php

declare(strict_types=1);

namespace Workbench\App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('demo::layout')]
class Detail extends Component
{
    public function render(): View
    {
        return view('demo::livewire.detail');
    }
}
