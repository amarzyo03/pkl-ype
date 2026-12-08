<?php

namespace App\Http\Controllers;

use App\Models\absensiModel;
use App\Models\dudiModel;
use App\Models\guruMapelKelasModel;
use App\Models\guruModel;
use App\Models\jurnalModel;
use App\Models\pendaftaranModel;
use App\Models\siswaModel;
use App\Models\tugasModel;
use App\Models\tugasStatusModel;
use App\Models\userModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class userGuruController extends Controller
{
    protected $user_id;

    protected $guru;

    public function __construct()
    {
        $this->user_id = userModel::find(session('auth_id'))->id_user;
        $this->guru = guruModel::find($this->user_id);
    }

    public function dashboard(): View
    {
        $guru = $this->guru;
        $dudi = dudiModel::query()
            ->where('id_guru', $guru->id)
            ->orderBy('nama')
            ->get(['id', 'nama']);
        $totalDudi = $dudi->count();
        $studentIds = pendaftaranModel::query()
            ->where('status', 'disetujui')
            ->whereHas('dudi', function (Builder $query) use ($guru): void {
                $query->where('id_guru', $guru->id);
            })
            ->pluck('id_siswa');
        $totalSiswa = $studentIds->unique()->count();
        $totalAbsensi = absensiModel::query()
            ->whereIn('id_siswa', $studentIds)
            ->count();
        $totalTugas = $this->ownedTasks()->count();
        $totalPengumpulan = tugasStatusModel::query()
            ->whereIn('id_siswa', $studentIds)
            ->whereIn('id_tugas', $this->ownedTasks()->select('id'))
            ->where('status', 'dikerjakan')
            ->count();
        $absensiTerbaru = absensiModel::query()
            ->with(['siswa.kelas'])
            ->whereIn('id_siswa', $studentIds)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();
        $tugasTerbaru = $this->ownedTasks()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();

        return view('userGuru.dashboard', compact(
            'guru',
            'dudi',
            'totalDudi',
            'totalSiswa',
            'totalAbsensi',
            'totalTugas',
            'totalPengumpulan',
            'absensiTerbaru',
            'tugasTerbaru',
        ));
    }

    public function daftarSiswa(): View
    {
        $siswas = siswaModel::query()
            ->with(['kelas', 'pendaftaran.dudi'])
            ->whereHas('pendaftaran.dudi', function (Builder $query): void {
                $query->where('id_guru', $this->guru->id);
            })
            ->orderBy('nama')
            ->get();

        return view('userGuru.daftar-siswa.index', compact('siswas'));
    }

    public function daftarDudi(): View
    {
        $dudi = dudiModel::query()
            ->with(['jurusan', 'guru'])
            ->where('id_guru', $this->guru->id)
            ->get();

        return view('userGuru.daftar-dudi.index', compact('dudi'));
    }

    public function tugas(Request $request): View
    {
        $query = $this->ownedTasks()->with('guru');
        $search = trim($request->string('search')->toString());

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('guru', function (Builder $guruQuery) use ($search): void {
                        $guruQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = (int) $request->input('perPage', 15);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $tugas = $query
            ->orderByDesc('id')
            ->paginate($perPage)
            ->appends($request->query());
        $guru = $this->guru;

        if ($request->ajax()) {
            return view('userGuru.tugas._results', compact('tugas'));
        }

        return view('userGuru.tugas.index', compact('tugas', 'guru', 'search'));
    }

    public function statusTugas(Request $request, string $id): View
    {
        $tugas = $this->ownedTasks()->findOrFail($id);
        $allSiswas = $this->teachingClassStudents()
            ->with('kelas')
            ->get();
        $siswaSelesaiIds = tugasStatusModel::query()
            ->where('id_tugas', $tugas->id)
            ->where('status', 'dikerjakan')
            ->whereIn('id_siswa', $allSiswas->modelKeys())
            ->pluck('id_siswa');
        $pengumpulanFiles = tugasStatusModel::query()
            ->where('id_tugas', $tugas->id)
            ->where('status', 'dikerjakan')
            ->whereNotNull('file')
            ->whereIn('id_siswa', $allSiswas->modelKeys())
            ->orderByDesc('id')
            ->get(['id_siswa', 'file'])
            ->unique('id_siswa')
            ->keyBy('id_siswa');
        $jumlahSelesai = $allSiswas->whereIn('id', $siswaSelesaiIds)->count();
        $jumlahBelum = $allSiswas->whereNotIn('id', $siswaSelesaiIds)->count();
        $search = trim($request->string('search')->toString());
        $sort = $request->string('sort')->toString();
        $sort = in_array($sort, ['nis', 'nisn', 'nama', 'kelas', 'status'], true) ? $sort : 'nama';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';
        $siswas = $allSiswas;

        if ($search !== '') {
            $normalizedSearch = Str::lower($search);
            $siswas = $siswas->filter(function (siswaModel $siswa) use ($normalizedSearch, $siswaSelesaiIds): bool {
                $status = $siswaSelesaiIds->contains($siswa->id) ? 'sudah mengerjakan' : 'belum mengerjakan';
                $searchableValues = [$siswa->nis, $siswa->nisn, $siswa->nama, $siswa->kelas?->nama, $status];

                foreach ($searchableValues as $value) {
                    if (Str::contains(Str::lower((string) $value), $normalizedSearch)) {
                        return true;
                    }
                }

                return false;
            });
        }

        $siswas = $siswas->sortBy(
            fn (siswaModel $siswa): string => match ($sort) {
                'nis' => (string) $siswa->nis,
                'nisn' => (string) $siswa->nisn,
                'kelas' => (string) ($siswa->kelas?->nama ?? ''),
                'status' => $siswaSelesaiIds->contains($siswa->id) ? 'sudah' : 'belum',
                default => (string) $siswa->nama,
            },
            SORT_NATURAL | SORT_FLAG_CASE,
            $direction === 'desc',
        )->values();

        $viewData = compact(
            'tugas',
            'siswas',
            'siswaSelesaiIds',
            'pengumpulanFiles',
            'jumlahSelesai',
            'jumlahBelum',
            'search',
            'sort',
            'direction',
        );

        if ($request->ajax()) {
            return view('userGuru.tugas._status-results', $viewData);
        }

        return view('userGuru.tugas.status', $viewData);
    }

    public function downloadPengumpulanFile(string $id, string $idSiswa): StreamedResponse
    {
        $tugas = $this->ownedTasks()->findOrFail($id);

        $this->teachingClassStudents()
            ->whereKey($idSiswa)
            ->firstOrFail();

        $pengumpulan = tugasStatusModel::query()
            ->where('id_tugas', $tugas->id)
            ->where('id_siswa', $idSiswa)
            ->where('status', 'dikerjakan')
            ->whereNotNull('file')
            ->orderByDesc('id')
            ->firstOrFail();

        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk('task_attachments');
        $path = 'assets/static/tugas-pengumpulan/'.basename($pengumpulan->file);
        abort_unless($storage->exists($path), 404);

        return $storage->download($path, basename($pengumpulan->file));
    }

    public function addTugas(): View
    {
        $guru = $this->guru;
        $mataPelajaran = $this->teacherSubjects();

        return view('userGuru.tugas.add', compact('guru', 'mataPelajaran'));
    }

    public function saveTugas(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['id_guru'] = $this->guru->id;
        $validated['file'] = $request->hasFile('file')
            ? $this->storeAttachment($request->file('file'), $validated['tanggal'], $validated['judul'])
            : null;

        tugasModel::query()->create($validated);

        return redirect()->route('tugas')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function editTugas(string $id): View
    {
        $tugas = $this->ownedTasks()->with('guru')->findOrFail($id);
        $guru = $this->guru;
        $mataPelajaran = $this->teacherSubjects();

        return view('userGuru.tugas.edit', compact('tugas', 'guru', 'mataPelajaran'));
    }

    public function updateTugas(Request $request, string $id): RedirectResponse
    {
        $tugas = $this->ownedTasks()->findOrFail($id);
        $validated = $request->validate($this->rules());
        $oldFile = $tugas->file;
        $validated['id_guru'] = $this->guru->id;

        if ($request->hasFile('file')) {
            $validated['file'] = $this->storeAttachment(
                $request->file('file'),
                $validated['tanggal'],
                $validated['judul'],
            );
        } else {
            unset($validated['file']);
        }

        $tugas->update($validated);

        if (isset($validated['file']) && $oldFile !== null && basename($oldFile) !== $validated['file']) {
            Storage::disk('task_attachments')->delete($this->attachmentPath($oldFile));
        }

        return redirect()->route('tugas')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function deleteTugas(string $id): RedirectResponse
    {
        $tugas = $this->ownedTasks()->findOrFail($id);
        $file = $tugas->file;
        $tugas->delete();

        if ($file !== null) {
            Storage::disk('task_attachments')->delete($this->attachmentPath($file));
        }

        return redirect()->route('tugas')->with('success', 'Tugas berhasil dihapus.');
    }

    public function downloadTugasFile(string $id): StreamedResponse
    {
        $tugas = $this->ownedTasks()->findOrFail($id);
        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk('task_attachments');
        $path = $tugas->file === null ? null : $this->attachmentPath($tugas->file);
        abort_unless($path !== null && $storage->exists($path), 404);

        return $storage->download($path, basename($tugas->file));
    }

    public function absensi(Request $request): View
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $tanggal = $validated['tanggal'] ?? null;
        $absensi = absensiModel::query()
            ->with(['siswa.kelas', 'siswa.pendaftaran.dudi'])
            ->when($tanggal !== null, function (Builder $query) use ($tanggal): void {
                $query->whereDate('tanggal', $tanggal);
            })
            ->whereHas('siswa.pendaftaran', function (Builder $query): void {
                $query->where('status', 'disetujui')
                    ->whereHas('dudi', function (Builder $dudiQuery): void {
                        $dudiQuery->where('id_guru', $this->guru->id);
                    });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        if ($request->ajax()) {
            return view('userGuru.absensi._results', compact('absensi', 'tanggal'));
        }

        return view('userGuru.absensi.index', compact('absensi', 'tanggal'));
    }

    public function jurnal(): View
    {
        $jurnal = jurnalModel::query()
            ->with(['siswa.kelas', 'siswa.pendaftaran.dudi'])
            ->whereHas('siswa.pendaftaran', function (Builder $query): void {
                $query->where('status', 'disetujui')
                    ->whereHas('dudi', function (Builder $dudiQuery): void {
                        $dudiQuery->where('id_guru', $this->guru->id);
                    });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('userGuru.jurnal.index', compact('jurnal'));
    }

    private function ownedTasks(): Builder
    {
        return tugasModel::query()->where('id_guru', $this->guru->id);
    }

    private function teacherSubjects(): string
    {
        return guruMapelKelasModel::query()
            ->with('mapel:id,nama')
            ->where('id_guru', $this->guru->id)
            ->get()
            ->pluck('mapel.nama')
            ->filter()
            ->unique()
            ->sort()
            ->implode(', ');
    }

    private function teachingClassStudents(): Builder
    {
        $classIds = guruMapelKelasModel::query()
            ->where('id_guru', $this->guru->id)
            ->select('id_kelas');

        return siswaModel::query()->with('kelas')->whereIn('id_kelas', $classIds);
    }

    private function storeAttachment(UploadedFile $file, string $tanggal, string $judul): string
    {
        $date = Carbon::parse($tanggal)->format('Y-m-d');
        $filename = $date.'_'.(Str::slug($judul) ?: 'tugas').'.'.$file->extension();
        $storedPath = Storage::disk('task_attachments')->putFileAs(
            'assets/static/tugas',
            $file,
            $filename,
        );

        if ($storedPath === false) {
            throw new RuntimeException('Lampiran tugas gagal disimpan.');
        }

        return $filename;
    }

    private function attachmentPath(string $filename): string
    {
        return 'assets/static/tugas/'.basename($filename);
    }

    private function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'file' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:1024',
            ],
        ];
    }
}
