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
        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('tugas.add'))
            ->assertOk()
            ->assertSee('name="id_mapel"', false)
            ->assertSee('value="'.$indonesian->id.'"', false)
            ->assertSee('value="'.$math->id.'"', false)
            ->assertDontSee('Mapel Guru Lain');

        $task = tugasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $indonesian->id,
            'tanggal' => '2026-12-01',
            'judul' => 'Tugas Mapel',
            'deskripsi' => 'Deskripsi tugas.',
        ]);

        $editResponse = $this->get(route('tugas.edit', $task->id))
            ->assertOk();
        $this->assertMatchesRegularExpression(
            '/<option value="'.$indonesian->id.'"\s+selected>/',
            $editResponse->getContent(),
        );

        $this->post(route('tugas.save'), [
            'id_mapel' => $math->id,
            'tanggal' => '2026-12-02',
            'judul' => 'Tugas Matematika',
            'deskripsi' => 'Deskripsi tugas matematika.',
        ])
            ->assertRedirect(route('tugas'));

        $this->assertDatabaseHas('tb_tugas', [
            'id_guru' => $teacher->id,
            'id_mapel' => $math->id,
            'judul' => 'Tugas Matematika',
        ]);

        $this->from(route('tugas.add'))
            ->post(route('tugas.save'), [
                'id_mapel' => $otherSubject->id,
                'tanggal' => '2026-12-03',
                'judul' => 'Tugas Mapel Lain',
                'deskripsi' => 'Tidak boleh disimpan.',
            ])
            ->assertRedirect(route('tugas.add'))
            ->assertSessionHasErrors('id_mapel');
    }
}
