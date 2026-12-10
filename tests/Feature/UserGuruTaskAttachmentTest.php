<?php

namespace Tests\Feature;

use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\mapelModel;
use App\Models\tugasModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserGuruTaskAttachmentTest extends TestCase
{
    use RefreshDatabase;

    private int $subjectId;

    public function test_task_upload_accepts_supported_file_types(): void
    {
        Storage::fake('task_attachments');
        $this->signInAsTeacher();

        $uploads = [
            UploadedFile::fake()->image('materi.jpg'),
            UploadedFile::fake()->image('materi.jpeg'),
            UploadedFile::fake()->image('materi.png'),
            UploadedFile::fake()->create('materi.pdf', 100, 'application/pdf'),
            UploadedFile::fake()->create('batas.pdf', 1024, 'application/pdf'),
        ];

        foreach ($uploads as $index => $upload) {
            $title = 'Lampiran '.$index;

            $this->post(route('tugas.save'), [
                'id_mapel' => $this->subjectId,
                'tanggal' => '2026-12-01',
                'judul' => $title,
                'deskripsi' => 'Materi tugas.',
                'file' => $upload,
            ])->assertRedirect(route('tugas'));

            $task = tugasModel::query()->where('judul', $title)->firstOrFail();
            $this->assertStringEndsWith('.'.$upload->extension(), $task->file);
            Storage::disk('task_attachments')->assertExists('assets/static/tugas/'.$task->file);
        }
    }

    public function test_task_upload_rejects_unsupported_types_and_files_over_one_megabyte(): void
    {
        $this->signInAsTeacher();

        $this->post(route('tugas.save'), [
            'id_mapel' => $this->subjectId,
            'tanggal' => '2026-12-01',
            'judul' => 'File terlalu besar',
            'deskripsi' => 'Materi tugas.',
            'file' => UploadedFile::fake()->create('besar.pdf', 1025, 'application/pdf'),
        ])->assertSessionHasErrors('file');

        $this->post(route('tugas.save'), [
            'id_mapel' => $this->subjectId,
            'tanggal' => '2026-12-01',
            'judul' => 'Tipe file salah',
            'deskripsi' => 'Materi tugas.',
            'file' => UploadedFile::fake()->create(
                'materi.docx',
                100,
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('tb_tugas', 0);
    }

    private function signInAsTeacher(): void
    {
        $teacher = guruModel::query()->create(['nama' => 'Guru Pengujian']);
        $user = userModel::query()->create([
            'id_user' => (string) $teacher->id,
            'username' => 'guru-lampiran',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru']);
        $subject = mapelModel::query()->create([
            'kode' => 'lampiran',
            'nama' => 'Mata Pelajaran Lampiran',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $teacher->id,
            'id_mapel' => $subject->id,
            'id_kelas' => 1,
        ]);
        $this->subjectId = $subject->id;
    }
}
