<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilPesantrenTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_profil_pesantren_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('profil-pesantren.edit'));

        $response->assertOk();
    }
}
