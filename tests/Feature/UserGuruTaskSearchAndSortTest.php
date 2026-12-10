<?php

namespace Tests\Feature;

use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\mapelModel;
use App\Models\tugasModel;
use App\Models\userModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuruTaskSearchAndSortTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_page_renders_sort_controls_alongside_ajax_search(): void
    {
        ['user' => $user] = $this->createTaskFixture();

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->get(route('tugas'))
            ->assertOk()
            ->assertViewIs('userGuru.tugas.index')
            ->assertSee('name="search"', false)
            ->assertSee('data-sort="tanggal"', false)
            ->assertSee('data-sort="judul"', false)
            ->assertSee('data-sort="file"', false)
            ->assertSee('Mata Pelajaran')
            ->assertSee('Mapel Task Search');
    }

    public function test_ajax_search_and_sort_are_applied_to_the_paginated_results(): void
    {
        ['user' => $user] = $this->createTaskFixture();
        $headers = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('tugas', ['search' => 'deployment']))
            ->assertOk()
            ->assertViewIs('userGuru.tugas._results')
            ->assertSee('Deployment checklist')
            ->assertDontSee('Alpha task')
            ->assertDontSee('Bravo task');

        $this->withSession(['auth_id' => $user->id, 'auth_role' => 'guru'])
            ->withHeaders($headers)
            ->get(route('tugas', ['sort' => 'judul', 'direction' => 'asc']))
            ->assertOk()
            ->assertViewIs('userGuru.tugas._results')
            ->assertSeeInOrder(['Alpha task', 'Bravo task', 'Deployment checklist']);
    }

    /**
     * @return array{user: userModel}
     */
    private function createTaskFixture(): array
    {
        $guru = guruModel::query()->create(['nama' => 'Guru Task Search']);
        $mapel = mapelModel::query()->create([
            'kode' => 'TASK-SEARCH',
            'nama' => 'Mapel Task Search',
            'jenis' => 'produktif',
        ]);
        guruMapelKelasModel::query()->create([
            'id_guru' => $guru->id,
            'id_mapel' => $mapel->id,
            'id_kelas' => 1,
        ]);
        $user = userModel::query()->create([
            'id_user' => (string) $guru->id,
            'username' => 'guru-task-search',
            'password' => 'password',
            'role' => 'guru',
            'status' => 'active',
        ]);

        foreach ([
            ['judul' => 'Alpha task', 'deskripsi' => 'Catatan alpha'],
            ['judul' => 'Bravo task', 'deskripsi' => 'Catatan bravo'],
            ['judul' => 'Deployment checklist', 'deskripsi' => 'Deployment task notes'],
        ] as $taskData) {
            tugasModel::query()->create([
                'id_guru' => $guru->id,
                'id_mapel' => $mapel->id,
                'tanggal' => '2026-12-08',
                ...$taskData,
            ]);
        }

        return ['user' => $user];
    }
}
