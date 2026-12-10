<?php

namespace Tests\Feature;

use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\jurusanModel;
use App\Models\kelasModel;
use App\Models\mapelModel;
use App\Models\siswaModel;
use App\Models\tugasModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserSiswaTaskAttachmentValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_submission_form_shows_file_preparation_status(): void
    {
        ['user' => $user, 'task' => $task] = $this->createSubmissionFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'siswa'])
            ->get(route('userSiswa.tugas.kerjakan', $task->id))
            ->assertOk()
            ->assertSeeInOrder(['id="mata_pelajaran"', 'id="judul"'], false)
            ->assertSee('value="Mapel Upload"', false)
            ->assertSee('id="task-file-status"', false)
            ->assertSee('role="progressbar"', false)
            ->assertSee('class="task-file-check"', false);
    }

    public function test_task_list_shows_the_subject_selected_for_the_task(): void
    {
        ['user' => $user] = $this->createSubmissionFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'siswa'])
            ->get(route('userSiswa.tugas'))
            ->assertOk()
            ->assertSee('Mata Pelajaran')
            ->assertSee('Mapel Upload')
            ->assertDontSee('Mapel Lain Guru');
    }

    public function test_student_can_submit_supported_attachment_types(): void
    {
        Storage::fake('task_attachments');
        ['user' => $user, 'task' => $task] = $this->createSubmissionFixture();

        $supportedFiles = [
            UploadedFile::fake()->create('jawaban.jpg', 100, 'image/jpeg'),
            UploadedFile::fake()->create('jawaban.jpeg', 100, 'image/jpeg'),
            UploadedFile::fake()->image('jawaban.png'),
            UploadedFile::fake()->create('jawaban.pdf', 100, 'application/pdf'),
        ];

        foreach ($supportedFiles as $file) {
            $this->withSession(['auth_id' => $user->id, 'auth_role' => 'siswa'])
                ->post(route('userSiswa.tugas.kerjakan.attempt', $task->id), ['file' => $file])
                ->assertRedirect(route('userSiswa.tugas.kerjakan', $task->id))
                ->assertSessionHas('success');
        }

        $this->assertDatabaseCount('tb_tugas_status', count($supportedFiles));
    }

    public function test_student_cannot_submit_an_attachment_larger_than_one_megabyte(): void
    {
        Storage::fake('task_attachments');
        ['user' => $user, 'task' => $task] = $this->createSubmissionFixture();

        $this->from(route('userSiswa.tugas.kerjakan', $task->id))
            ->withSession(['auth_id' => $user->id, 'auth_role' => 'siswa'])
            ->post(route('userSiswa.tugas.kerjakan.attempt', $task->id), [
                'file' => UploadedFile::fake()->create('jawaban.pdf', 1025, 'application/pdf'),
            ])
            ->assertRedirect(route('userSiswa.tugas.kerjakan', $task->id))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('tb_tugas_status', 0);
        $this->assertSame([], Storage::disk('task_attachments')->allFiles());
    }

    /**
     * @return array{user: userModel, task: tugasModel}
     */
    private function createSubmissionFixture(): array
    {
        $jurusan = jurusanModel::query()->create([
            'kode' => 'UPLOAD',
            'nama' => 'Jurusan Upload',
        ]);
        $kelas = kelasModel::query()->create([
            'nama' => 'XI Upload',
            'id_jurusan' => $jurusan->id,
        ]);
        $guru = guruModel::query()->create(['nama' => 'Guru Upload']);
        $mapel = mapelModel::query()->create([
            'kode' => 'UPLOAD',
            'nama' => 'Mapel Upload',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $guru->id,
            'id_mapel' => $mapel->id,
            'id_kelas' => $kelas->id,
        ]);
        $otherSubject = mapelModel::query()->create([
            'kode' => 'UPLOAD-LAIN',
            'nama' => 'Mapel Lain Guru',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $guru->id,
            'id_mapel' => $otherSubject->id,
            'id_kelas' => $kelas->id,
        ]);
        $siswa = siswaModel::query()->create([
            'nis' => 'UPLOAD-1',
            'nisn' => 'UPLOAD-1',
            'nama' => 'Siswa Upload',
            'id_kelas' => $kelas->id,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $siswa->id,
            'username' => 'siswa-upload',
            'password' => 'password',
            'role' => 'siswa',
            'status' => 'active',
        ]);
        $task = tugasModel::query()->create([
            'id_guru' => $guru->id,
            'id_mapel' => $mapel->id,
            'tanggal' => '2026-12-08',
            'judul' => 'Tugas Upload',
            'deskripsi' => 'Kirim lampiran.',
        ]);

        return ['user' => $user, 'task' => $task];
    }
}
