<?php

namespace Tests\Feature;

use App\Models\SchoolSetting;
use App\Models\User;
use App\Services\WebsiteContentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KepalaSekolahProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_changing_headmaster_name_updates_public_principal_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'role' => 'kepala_sekolah',
        ]);

        SchoolSetting::create([
            'key' => 'principal_name',
            'value' => 'Nama Lama',
        ]);

        app(WebsiteContentService::class)->getSettings();

        $response = $this
            ->actingAs($user)
            ->put(route('kepsek.profile.update'), [
                'name' => 'Dr. Nama Baru, M.Pd.',
                'nip' => '123456789',
                'email' => $user->email,
            ]);

        $response->assertRedirect(route('kepsek.profile'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Dr. Nama Baru, M.Pd.',
        ]);

        $this->assertDatabaseHas('school_settings', [
            'key' => 'principal_name',
            'value' => 'Dr. Nama Baru, M.Pd.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dr. Nama Baru, M.Pd.');
    }
}
