@forelse ($siswas as $siswa)
    <tr class="data-row">
        <td>{{ $loop->iteration }}</td>
        <td>{{ $siswa->nis }}</td>
        <td>{{ $siswa->nisn }}</td>
        <td>{{ $siswa->nama }}</td>
        <td>{{ $siswa->kelas?->nama ?? '-' }}</td>
        <td>
            @if ($siswaSelesaiIds->contains($siswa->id))
                <span class="badge dot success">Sudah mengerjakan</span>
            @else
                <span class="badge dot warning">Belum mengerjakan</span>
            @endif
        </td>
        <td>
            @if ($pengumpulanFiles->has($siswa->id))
                @php
                    $file = $pengumpulanFiles->get($siswa->id)->file;
                @endphp
                <a href="{{ route('tugas.pengumpulan.file', [$tugas->id, $siswa->id]) }}"
                    class="btn btn--ghost btn--small" title="Unduh {{ basename($file) }}">
                    Unduh file
                </a>
            @else
                <span class="text-muted">-</span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center text-muted">
            {{ $search !== '' ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Belum ada siswa terdaftar pada DUDI guru ini.' }}
        </td>
    </tr>
@endforelse
