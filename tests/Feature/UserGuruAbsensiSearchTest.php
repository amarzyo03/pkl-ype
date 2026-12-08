<?php

namespace Tests\Feature;

use App\Models\absensiModel;
use App\Models\dudiModel;
use App\Models\guruModel;
use App\Models\jurusanModel;
use App\Models\kelasModel;
use App\Models\pendaftaranModel;
use App\Models\siswaModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuruAbsensiSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_absensi_page_renders_search_and_sort_controls(): void
    {
        ['user' => $user] = $this->createAttendanceFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('userGuru.absensi'))
            ->assertOk()
            ->assertViewIs('userGuru.absensi.index')
            ->assertSee('id="absensi-search"', false)
            ->assertSee('data-sort="tanggal"', false)
            ->assertSee('data-sort="status"', false);
    }

    public function test_ajax_search_filters_and_sort_orders_attendance_rows(): void
    {
        ['user' => $user] = $this->createAttendanceFixture();
        $headers = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('userGuru.absensi', ['search' => 'sakit']))
            ->assertOk()
            ->assertViewIs('userGuru.absensi._results')
            ->assertSee('Budi')
            ->assertDontSee('Alma')
            ->assertDontSee('Citra');

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('userGuru.absensi', ['sort' => 'nama', 'direction' => 'desc']))
            ->assertOk()
            ->assertViewIs('userGuru.absensi._results')
            ->assertSeeInOrder(['Citra', 'Budi', 'Alma']);
    }

    /**
     * @return array{user: userModel}
     */
    private function createAttendanceFixture(): array
    {
        $jurusan = jurusanModel::query()->create([
            'kode' => 'ABS-SEARCH',
            'nama' => 'Jurusan Absensi',
        ]);
        $kelas = kelasModel::query()->create([
            'nama' => 'XI Absensi',
            'id_jurusan' => $jurusan->id,
        ]);
        $guru = guruModel::query()->create(['nama' => 'Guru Absensi Search']);
        $dudi = dudiModel::query()->create([
            'nama' => 'PT Mitra Search',
            'alamat' => 'Jl. Industri',
            'telp' => '021123456',
            'pic' => 'PIC',
            'id_jurusan' => $jurusan->id,
            'id_guru' => $guru->id,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $guru->id,
            'username' => 'guru-absensi-search',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);

        foreach ([
            ['nama' => 'Alma', 'status' => 'hadir'],
            ['nama' => 'Budi', 'status' => 'sakit'],
            ['nama' => 'Citra', 'status' => 'izin'],
        ] as $index => $attendanceData) {
            $student = siswaModel::query()->create([
                'nis' => '5000'.$index,
                'nisn' => '6000'.$index,
                'nama' => $attendanceData['nama'],
                'id_kelas' => $kelas->id,
            ]);
            pendaftaranModel::query()->create([
                'id_siswa' => (string) $student->id,
                'id_dudi' => (string) $dudi->id,
                'status' => 'disetujui',
            ]);
            absensiModel::query()->create([
                'id_siswa' => $student->id,
                'tanggal' => '2026-12-08',
                'status' => $attendanceData['status'],
            ]);
        }

        return ['user' => $user];
    }
}
