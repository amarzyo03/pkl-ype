<?php

namespace Tests\Feature;

use App\Models\siswaModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSiswaLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_light_and_dark_theme_radio_options(): void
    {
        $this->get(route('auth'))
            ->assertOk()
            ->assertSee('name="auth-theme" value="light"', false)
            ->assertSee('name="auth-theme" value="dark"', false)
            ->assertSee(asset('assets/static/background.jpg'), false)
            ->assertSee(asset('assets/static/logo-ype.png'), false)
            ->assertSee('.auth-main::before')
            ->assertSee('Mode Terang')
            ->assertSee('Mode Gelap');
    }

    public function test_siswa_can_login_and_open_the_student_dashboard(): void
    {
        siswaModel::query()->create([
            'nis' => 'SISWA-LAIN',
            'nisn' => 'SISWA-LAIN',
            'nama' => 'Siswa Lain',
            'id_kelas' => 1,
        ]);
        $siswa = siswaModel::query()->create([
            'nis' => 'SISWA-UJI',
            'nisn' => 'SISWA-UJI',
            'nama' => 'Siswa Pengujian',
            'id_kelas' => 1,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $siswa->id,
            'username' => 'siswa-pengujian',
            'password' => Hash::make('secret123'),
            'role' => 'siswa',
            'status' => 'active',
        ]);

        $this->post(route('auth.login'), [
            'username' => 'siswa-pengujian',
            'password' => 'secret123',
        ])->assertRedirect(route('userSiswa.dashboard'))
            ->assertSessionHas('auth_id', $user->id)
            ->assertSessionHas('auth_username', 'siswa-pengujian')
            ->assertSessionHas('auth_name', 'Siswa Pengujian')
            ->assertSessionHas('auth_role', 'siswa')
            ->assertSessionHas('success', 'Login Siswa berhasil');

        $this->get(route('userSiswa.dashboard'))->assertOk();
    }

    public function test_siswa_cannot_login_with_an_incorrect_password(): void
    {
        $siswa = siswaModel::query()->create([
            'nis' => 'SISWA-UJI',
            'nisn' => 'SISWA-UJI',
            'nama' => 'Siswa Pengujian',
            'id_kelas' => 1,
        ]);
        userModel::query()->create([
            'id_user' => (string) $siswa->id,
            'username' => 'siswa-pengujian',
            'password' => Hash::make('secret123'),
            'role' => 'siswa',
            'status' => 'active',
        ]);

        $this->post(route('auth.login'), [
            'username' => 'siswa-pengujian',
            'password' => 'password-salah',
        ])->assertRedirect(route('auth'))
            ->assertSessionHas('error', 'Username atau password salah')
            ->assertSessionHas('_old_input.username', 'siswa-pengujian')
            ->assertSessionMissing('_old_input.password')
            ->assertSessionMissing('auth_id');

        $this->get(route('auth'))
            ->assertOk()
            ->assertSee('value="siswa-pengujian"', false);
    }
}
