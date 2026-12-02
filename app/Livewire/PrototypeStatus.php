<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class PrototypeStatus extends Component
{
    public int $checks = 0;

    public function check(): void
    {
        $this->checks++;
    }

    public function render(): View
    {
        return view('livewire.prototype-status');
    }
}
