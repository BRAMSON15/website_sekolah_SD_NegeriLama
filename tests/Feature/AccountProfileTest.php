<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_view_and_update_their_own_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Guru Lama',
            'role' => 'guru',
            'nip' => '111111',
        ]);

        $this->actingAs($user)
            ->get(route('guru.profile'))
            ->assertOk()
            ->assertSeeText('Profil Guru');

        $response = $this->actingAs($user)
            ->put(route('guru.profile.update'), [
                'name' => 'Guru Baru',
                'nip' => '222222',
                'email' => 'guru-baru@example.test',
            ]);

        $response->assertRedirect(route('guru.profile'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Guru Baru',
            'nip' => '222222',
            'email' => 'guru-baru@example.test',
        ]);
    }

    public function test_admin_can_view_and_update_their_own_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Lama',
            'role' => 'admin',
            'nip' => '333333',
        ]);

        $this->actingAs($user)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSeeText('Profil Administrator');

        $response = $this->actingAs($user)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin Baru',
                'nip' => '444444',
                'email' => 'admin-baru@example.test',
            ]);

        $response->assertRedirect(route('admin.profile'));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Admin Baru',
            'nip' => '444444',
            'email' => 'admin-baru@example.test',
        ]);
    }
}
