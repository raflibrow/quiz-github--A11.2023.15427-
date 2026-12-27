<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_roles_can_change_password_with_their_current_password(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = User::create([
                'nama' => ucfirst($role),
                'email' => "{$role}-profile@example.test",
                'password' => Hash::make('password-lama'),
                'role' => $role,
            ]);

            $response = $this->actingAs($user)->put(route('profile.password.update'), [
                'password_lama' => 'password-lama',
                'password_baru' => 'password-baru-123',
                'konfirmasi_password' => 'password-baru-123',
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
        }
    }

    public function test_password_change_rejects_wrong_old_password_and_mismatched_confirmation(): void
    {
        $user = User::create([
            'nama' => 'Pasien',
            'email' => 'pasien-password-profile@example.test',
            'password' => Hash::make('password-lama'),
            'role' => 'pasien',
        ]);

        $response = $this->actingAs($user)->from(route('profile.show'))
            ->put(route('profile.password.update'), [
                'password_lama' => 'salah',
                'password_baru' => 'password-baru-123',
                'konfirmasi_password' => 'tidak-sama',
            ]);

        $response->assertSessionHasErrors(['password_lama', 'konfirmasi_password']);
        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }
}
