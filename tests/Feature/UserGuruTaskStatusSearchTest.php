<?php

namespace Tests\Feature;

use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\jurusanModel;
use App\Models\kelasModel;
use App\Models\mapelModel;
use App\Models\siswaModel;
use App\Models\tugasModel;
use App\Models\tugasStatusModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuruTaskStatusSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_page_renders_search_and_sort_controls(): void
    {
        ['task' => $task, 'user' => $user] = $this->createTaskStatusFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('tugas.status', $task->id))
            ->assertOk()
            ->assertViewIs('userGuru.tugas.status')
            ->assertSee('Guru: Guru Status AJAX')
            ->assertSee('Mata Pelajaran: Mapel Status AJAX')
            ->assertSee('Judul Tugas: Tugas Status AJAX')
            ->assertSee('id="status-search-form"', false)
            ->assertSee('data-sort="nama"', false)
            ->assertSee('data-sort="kelas"', false)
            ->assertSee('data-sort="status"', false);
    }

    public function test_ajax_search_filters_students_and_keeps_overall_totals(): void
    {
        ['task' => $task, 'user' => $user] = $this->createTaskStatusFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('tugas.status', ['id' => $task->id, 'search' => 'budi']))
            ->assertOk()
            ->assertViewIs('userGuru.tugas._status-results')
            ->assertSee('Budi')
            ->assertDontSee('Alma')
            ->assertDontSee('Citra')
            ->assertViewHas('jumlahSelesai', 1)
            ->assertViewHas('jumlahBelum', 2);
    }

    public function test_ajax_sort_orders_students_by_nis_descending(): void
    {
        ['task' => $task, 'user' => $user] = $this->createTaskStatusFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('tugas.status', [
                'id' => $task->id,
                'sort' => 'nis',
                'direction' => 'desc',
            ]))
            ->assertOk()
            ->assertViewIs('userGuru.tugas._status-results')
            ->assertSeeInOrder(['Citra', 'Alma', 'Budi']);
    }

    /**
     * @return array{task: tugasModel, user: userModel}
     */
    private function createTaskStatusFixture(): array
    {
        $jurusan = jurusanModel::query()->create([
            'kode' => 'STAT',
            'nama' => 'Jurusan Status',
        ]);
        $kelas = kelasModel::query()->create([
            'nama' => 'XI Status',
            'id_jurusan' => $jurusan->id,
        ]);
        $teacher = guruModel::query()->create(['nama' => 'Guru Status AJAX']);
        $mapel = mapelModel::query()->create([
            'kode' => 'STAT',
            'nama' => 'Mapel Status AJAX',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $mapel->id,
            'id_kelas' => $kelas->id,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $teacher->id,
            'username' => 'guru-status-ajax',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);
        $task = tugasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $mapel->id,
            'tanggal' => '2026-12-01',
            'judul' => 'Tugas Status AJAX',
            'deskripsi' => 'Tes pencarian dan pengurutan.',
        ]);
        $students = [];

        foreach ([
            ['nis' => '30002', 'nisn' => '90002', 'nama' => 'Alma'],
            ['nis' => '30001', 'nisn' => '90001', 'nama' => 'Budi'],
            ['nis' => '30003', 'nisn' => '90003', 'nama' => 'Citra'],
        ] as $studentData) {
            $students[] = siswaModel::query()->create([
                ...$studentData,
                'id_kelas' => $kelas->id,
            ]);
        }

        tugasStatusModel::query()->create([
            'id_tugas' => $task->id,
            'id_siswa' => $students[1]->id,
            'tanggal' => '2026-12-01',
            'status' => 'dikerjakan',
        ]);

        return [
            'task' => $task,
            'user' => $user,
        ];
    }
}
