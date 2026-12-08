<div class="table-responsive" tabindex="0" role="region" aria-label="Tabel absensi siswa">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:32px">#</th>
                @foreach (['tanggal' => 'Tanggal Absensi', 'nama' => 'Nama Siswa', 'kelas' => 'Kelas', 'dudi' => 'DUDI', 'foto' => 'Foto', 'status' => 'Status'] as $column => $label)
                    <th @if ($column !== 'foto') aria-sort="{{ $sort === $column ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif>
                        @if ($column === 'foto')
                            {{ $label }}
                        @else
                            <button class="btn btn--small absensi-sort" type="button" data-sort="{{ $column }}"
                                data-sort-label="{{ $label }}" aria-pressed="{{ $sort === $column ? 'true' : 'false' }}">
                                {{ $label }}
                                <span class="absensi-sort-indicator" aria-hidden="true">
                                    {{ $sort === $column ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}
                                </span>
                            </button>
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($absensi as $row)
                <tr class="data-row">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $row->siswa?->nama ?? 'Siswa tidak tersedia' }}</td>
                    <td>{{ $row->siswa?->kelas?->nama ?? '-' }}</td>
                    <td>{{ $row->siswa?->pendaftaran?->dudi?->nama ?? '-' }}</td>
                    <td>
                        @if ($row->foto)
                            <a href="{{ asset('assets/static/absensi/' . $row->foto) }}" target="_blank"
                                rel="noopener">
                                Lihat foto
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @php
                            $statusClass = match ($row->status) {
                                'hadir' => 'success',
                                'sakit', 'izin' => 'warning',
                                'alpa' => 'danger',
                                default => 'info',
                            };
                        @endphp
                        <span class="badge dot {{ $statusClass }}">{{ ucfirst($row->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        @if ($search !== '')
                            Tidak ada data absensi yang cocok dengan pencarian.
                        @elseif ($tanggal)
                            Tidak ada data absensi pada
                            {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}.
                        @else
                            Belum ada data absensi.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="data-foot">
    <div class="data-foot-info">
        @if ($absensi->isNotEmpty())
            Menampilkan {{ $absensi->count() }} absensi
            @if ($tanggal)
                pada {{ \Illuminate\Support\Carbon::parse($tanggal)->format('d/m/Y') }}
            @else
                dari semua tanggal
            @endif
            @if ($search !== '')
                · hasil pencarian "{{ $search }}"
            @endif
        @else
            @if ($search !== '')
                Tidak ada absensi yang cocok dengan pencarian
            @elseif ($tanggal)
                Tidak ada absensi pada tanggal ini
            @else
                Tidak ada data absensi
            @endif
        @endif
    </div>
</div>
