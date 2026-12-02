<?php

namespace Tests\Feature;

use App\Livewire\PrototypeStatus;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireIntegrationTest extends TestCase
{
    public function test_livewire_component_renders_and_handles_an_action(): void
    {
        Livewire::test(PrototypeStatus::class)
            ->assertSee('Livewire 4 aktif')
            ->assertSee('Cek Interaksi (0)')
            ->call('check')
            ->assertSee('Cek Interaksi (1)');
    }

    public function test_adminlte_test_page_loads_livewire_component_and_assets(): void
    {
        $response = $this->get('/test-layout');

        $response->assertOk();
        $response->assertSee('Livewire Integration');
        $response->assertSee('wire:snapshot', false);
        $response->assertSee('/livewire.js?id=', false);
        $response->assertSee('data-update-uri', false);
    }
}
