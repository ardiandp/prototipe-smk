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
        $response->assertSee('theme/adminlte/dist/css/adminlte.min.css', false);
        $response->assertSee('theme/adminlte/dist/js/adminlte.min.js', false);
        $response->assertDontSee('theme/adminlte/dist/css/adminlte.css', false);
        $response->assertDontSee('dist/js/demo/', false);
        $response->assertDontSee('skins/_all-skins.min.css', false);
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
        $response->assertSee('Log out');
    }
}
