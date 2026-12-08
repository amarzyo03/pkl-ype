<div class="table-responsive" tabindex="0" role="region" aria-label="Tabel jurnal siswa">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:32px">#</th>
                @foreach (['tanggal' => 'Tanggal', 'nama' => 'Nama Siswa', 'kelas' => 'Kelas', 'dudi' => 'DUDI', 'kegiatan' => 'Kegiatan'] as $column => $label)
                    <th aria-sort="{{ $sort === $column ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                        <button class="btn btn--small jurnal-sort" type="button" data-sort="{{ $column }}"
                            data-sort-label="{{ $label }}" aria-pressed="{{ $sort === $column ? 'true' : 'false' }}">
                            {{ $label }}
                            <span class="jurnal-sort-indicator" aria-hidden="true">
                                {{ $sort === $column ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}
                            </span>
                        </button>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($jurnal as $item)
                <tr class="data-row">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $item->siswa?->nama ?? 'Siswa tidak tersedia' }}</td>
                    <td>{{ $item->siswa?->kelas?->nama ?? '-' }}</td>
                    <td>{{ $item->siswa?->pendaftaran?->dudi?->nama ?? '-' }}</td>
                    <td>{{ $item->kegiatan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        {{ $search !== '' ? 'Tidak ada jurnal yang cocok dengan pencarian.' : 'Belum ada jurnal siswa bimbingan.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="data-foot">
    <div class="data-foot-info">
        @if ($jurnal->isNotEmpty())
            Menampilkan {{ $jurnal->count() }} jurnal siswa bimbingan
            @if ($search !== '')
                · hasil pencarian "{{ $search }}"
            @endif
        @elseif ($search !== '')
            Tidak ada jurnal yang cocok dengan pencarian
        @else
            Tidak ada jurnal siswa bimbingan
        @endif
    </div>
</div>
