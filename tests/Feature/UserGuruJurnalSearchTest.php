<?php

namespace Tests\Feature;

use App\Models\dudiModel;
use App\Models\guruModel;
use App\Models\jurnalModel;
use App\Models\jurusanModel;
use App\Models\kelasModel;
use App\Models\pendaftaranModel;
use App\Models\siswaModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuruJurnalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_jurnal_page_renders_search_and_sort_controls(): void
    {
        ['user' => $user] = $this->createJournalFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('userGuru.jurnal'))
            ->assertOk()
            ->assertViewIs('userGuru.jurnal.index')
            ->assertSee('id="jurnal-search"', false)
            ->assertSee('data-sort="tanggal"', false)
            ->assertSee('data-sort="kegiatan"', false);
    }

    public function test_ajax_search_filters_and_sort_orders_journals(): void
    {
        ['user' => $user] = $this->createJournalFixture();
        $headers = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('userGuru.jurnal', ['search' => 'fitur laporan']))
            ->assertOk()
            ->assertViewIs('userGuru.jurnal._results')
            ->assertSee('Mengerjakan fitur laporan')
            ->assertDontSee('Menguji aplikasi')
            ->assertDontSee('Membuat dokumentasi');

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('userGuru.jurnal', ['sort' => 'nama', 'direction' => 'desc']))
            ->assertOk()
            ->assertViewIs('userGuru.jurnal._results')
            ->assertSeeInOrder(['Citra', 'Budi', 'Alma']);
    }

    /**
     * @return array{user: userModel}
     */
    private function createJournalFixture(): array
    {
        $jurusan = jurusanModel::query()->create([
            'kode' => 'JRN-SEARCH',
            'nama' => 'Jurusan Jurnal Search',
        ]);
        $kelas = kelasModel::query()->create([
            'nama' => 'XI Jurnal Search',
            'id_jurusan' => $jurusan->id,
        ]);
        $guru = guruModel::query()->create(['nama' => 'Guru Jurnal Search']);
        $dudi = dudiModel::query()->create([
            'nama' => 'PT Mitra Jurnal Search',
            'alamat' => 'Jl. Industri',
            'telp' => '021123456',
            'pic' => 'PIC',
            'id_jurusan' => $jurusan->id,
            'id_guru' => $guru->id,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $guru->id,
            'username' => 'guru-jurnal-search',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);

        foreach ([
            ['nama' => 'Alma', 'kegiatan' => 'Mengerjakan fitur laporan'],
            ['nama' => 'Budi', 'kegiatan' => 'Menguji aplikasi'],
            ['nama' => 'Citra', 'kegiatan' => 'Membuat dokumentasi'],
        ] as $index => $journalData) {
            $student = siswaModel::query()->create([
                'nis' => '7000'.$index,
                'nisn' => '8000'.$index,
                'nama' => $journalData['nama'],
                'id_kelas' => $kelas->id,
            ]);
            pendaftaranModel::query()->create([
                'id_siswa' => (string) $student->id,
                'id_dudi' => (string) $dudi->id,
                'status' => 'disetujui',
            ]);
            jurnalModel::query()->create([
                'id_siswa' => $student->id,
                'tanggal' => '2026-12-08',
                'kegiatan' => $journalData['kegiatan'],
            ]);
        }

        return ['user' => $user];
    }
}
