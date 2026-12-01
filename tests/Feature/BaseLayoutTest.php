<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BaseLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_adminlte_layout_renders_for_guest(): void
    {
        $response = $this->get('/test-layout');

        $response->assertOk();
        $response->assertSee('AdminLTE Base Layout Test');
        $response->assertSee('SIM-SMK');
    }

    public function test_adminlte_layout_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/test-layout');

        $response->assertOk();
        $response->assertSee('AdminLTE Base Layout Test');
        $response->assertSee($user->name);
    }
}
