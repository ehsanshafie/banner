<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Component;

/**
 * Global toast — listens for the `toast` event dispatched by any component
 * (Transparency & Control: the user always sees what the system did).
 */
class Toast extends Component
{
    public ?string $message = null;

    public string $type = 'info';

    public function show(array $payload): void
    {
        $this->message = $payload['message'];
        $this->type = $payload['type'] ?? 'info';

        $this->js('setTimeout(() => window.dispatchEvent(new CustomEvent("toast-expired")), 3500)');
    }

    public function render()
    {
        return view('livewire.toast');
    }
}
