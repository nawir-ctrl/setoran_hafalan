<?php

namespace Tests\Feature;

use App\Models\JenisHafalan;
use App\Models\Pembina;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetoranPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembina_can_render_setoran_create_page(): void
    {
        $user = User::factory()->create([
            'role' => 'pembina',
        ]);

        Pembina::create([
            'user_id' => $user->id,
            'nip' => '12345',
            'no_hp' => '08123',
        ]);

        JenisHafalan::create([
            'nama' => 'Al-Qur\'an',
            'slug' => 'al-quran',
            'is_quran' => true,
        ]);

        $response = $this->actingAs($user)->get(route('setoran.create'));

        $response->assertOk();
    }
}
