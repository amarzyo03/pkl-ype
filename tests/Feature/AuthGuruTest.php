<?php

namespace Tests\Feature;

use App\Models\guruModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_login_and_open_the_teacher_dashboard(): void
    {
        $guru = guruModel::query()->create(['nama' => 'Guru Pengujian']);
        $user = userModel::query()->create([
            'id_user' => (string) $guru->id,
            'username' => 'guru-pengujian',
            'password' => Hash::make('secret123'),
            'role' => 'guru',
            'status' => 'active',
        ]);

        $this->post(route('auth.login'), [
            'username' => 'guru-pengujian',
            'password' => 'secret123',
        ])->assertRedirect(route('userGuru.dashboard'))
            ->assertSessionHas('auth_id', $user->id)
            ->assertSessionHas('auth_username', 'guru-pengujian')
            ->assertSessionHas('auth_name', 'Guru Pengujian')
            ->assertSessionHas('auth_role', 'guru')
            ->assertSessionHas('success', 'Login Guru berhasil');

        $this->get(route('userGuru.dashboard'))->assertOk();
    }

    public function test_guru_cannot_login_with_an_incorrect_password(): void
    {
        $guru = guruModel::query()->create(['nama' => 'Guru Pengujian']);
        userModel::query()->create([
            'id_user' => (string) $guru->id,
            'username' => 'guru-pengujian',
            'password' => Hash::make('secret123'),
            'role' => 'guru',
            'status' => 'active',
        ]);

        $this->post(route('auth.login'), [
            'username' => 'guru-pengujian',
            'password' => 'password-salah',
        ])->assertRedirect(route('auth'))
            ->assertSessionHas('error', 'Username atau password salah')
            ->assertSessionMissing('auth_id');
    }
}
