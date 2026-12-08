<?php

namespace Tests\Feature;

use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\jurusanModel;
use App\Models\kelasModel;
use App\Models\mapelModel;
use App\Models\tugasModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuruTaskSubjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_forms_show_unique_subjects_for_the_logged_in_teacher(): void
    {
        $jurusan = jurusanModel::query()->create([
            'kode' => 'SUBJ',
            'nama' => 'Jurusan Mapel',
        ]);
        $firstClass = kelasModel::query()->create([
            'nama' => 'XI RPL 1',
            'id_jurusan' => $jurusan->id,
        ]);
        $secondClass = kelasModel::query()->create([
            'nama' => 'XI RPL 2',
            'id_jurusan' => $jurusan->id,
        ]);
        $teacher = guruModel::query()->create(['nama' => 'Guru Login']);
        $otherTeacher = guruModel::query()->create(['nama' => 'Guru Lain']);
        $math = mapelModel::query()->create([
            'kode' => 'MAT',
            'nama' => 'Matematika',
            'jenis' => 'produktif',
        ]);
        $indonesian = mapelModel::query()->create([
            'kode' => 'BIN',
            'nama' => 'Bahasa Indonesia',
            'jenis' => 'produktif',
        ]);
        $otherSubject = mapelModel::query()->create([
            'kode' => 'OTHER',
            'nama' => 'Mapel Guru Lain',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $math->id,
            'id_kelas' => $firstClass->id,
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $math->id,
            'id_kelas' => $secondClass->id,
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $indonesian->id,
            'id_kelas' => $firstClass->id,
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $otherTeacher->id,
            'id_mapel' => $otherSubject->id,
            'id_kelas' => $firstClass->id,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $teacher->id,
            'username' => 'guru-mapel',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);
        $expectedInput = 'value="Bahasa Indonesia, Matematika" readonly';

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('tugas.add'))
            ->assertOk()
            ->assertSee($expectedInput, false)
            ->assertDontSee('Mapel Guru Lain');

        $task = tugasModel::query()->create([
            'id_guru' => $teacher->id,
            'tanggal' => '2026-12-01',
            'judul' => 'Tugas Mapel',
            'deskripsi' => 'Deskripsi tugas.',
        ]);

        $this->get(route('tugas.edit', $task->id))
            ->assertOk()
            ->assertSee($expectedInput, false);
    }
}
