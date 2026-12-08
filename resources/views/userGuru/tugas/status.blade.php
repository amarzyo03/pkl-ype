@extends('app')
@push('styles')
    <style>
        .status-sort {
            white-space: nowrap;
        }

        .status-sort-indicator {
            margin-left: 4px;
        }

        .status-sort.is-active {
            color: var(--primary);
        }
    </style>
@endpush

@section('content')
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Workspace · Tugas · Status</span>
            <h1 class="hero-title">Status <span class="accent">Pengerjaan</span></h1>
            <p class="hero-sub">Daftar siswa untuk tugas: {{ $tugas->judul }}</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('tugas') }}" class="btn btn--ghost">Kembali ke Tugas</a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Rekap pengerjaan</span>
                    <h2 class="card-title" id="status-student-count">Status Siswa ({{ $siswas->count() }})</h2>
                </div>
            </div>
            <form id="status-search-form" action="{{ route('tugas.status', $tugas->id) }}" method="GET"
                class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:420px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input class="input" type="search" id="status-search" name="search"
                            placeholder="Cari NIS, NISN, nama, kelas, atau status..." value="{{ $search }}">
                    </div>
                    <input type="hidden" id="status-sort-field" name="sort" value="{{ $sort }}">
                    <input type="hidden" id="status-sort-direction" name="direction" value="{{ $direction }}">
                    <button class="btn btn--ghost" type="submit">Cari</button>
                </div>
            </form>
            <div class="data-foot-info" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px">
                <span class="badge dot success">Sudah: {{ $jumlahSelesai }} siswa</span>
                <span class="badge dot warning">Belum: {{ $jumlahBelum }} siswa</span>
            </div>
            <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel status tugas siswa">
                <table class="data-table" id="status-table">
                    <thead>
                        <tr>
                            <th style="width:32px">#</th>
                            <th aria-sort="{{ $sort === 'nis' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button class="btn btn--text btn--small status-sort" type="button" data-sort="nis"
                                    data-sort-label="NIS">
                                    NIS <span class="status-sort-indicator" aria-hidden="true">{{ $sort === 'nis' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </button>
                            </th>
                            <th aria-sort="{{ $sort === 'nisn' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button class="btn btn--ghost btn--small status-sort" type="button" data-sort="nisn"
                                    data-sort-label="NISN">
                                    NISN <span class="status-sort-indicator" aria-hidden="true">{{ $sort === 'nisn' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </button>
                            </th>
                            <th aria-sort="{{ $sort === 'nama' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button class="btn btn--ghost btn--small status-sort" type="button" data-sort="nama"
                                    data-sort-label="Nama Siswa">
                                    Nama Siswa <span class="status-sort-indicator" aria-hidden="true">{{ $sort === 'nama' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </button>
                            </th>
                            <th aria-sort="{{ $sort === 'kelas' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button class="btn btn--ghost btn--small status-sort" type="button" data-sort="kelas"
                                    data-sort-label="Kelas">
                                    Kelas <span class="status-sort-indicator" aria-hidden="true">{{ $sort === 'kelas' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </button>
                            </th>
                            <th aria-sort="{{ $sort === 'status' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <button class="btn btn--ghost btn--small status-sort" type="button" data-sort="status"
                                    data-sort-label="Status">
                                    Status <span class="status-sort-indicator" aria-hidden="true">{{ $sort === 'status' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </button>
                            </th>
                            <th>File dikirimkan</th>
                        </tr>
                    </thead>
                    <tbody id="status-results" aria-live="polite">
                        @include('userGuru.tugas._status-results')
                    </tbody>
                </table>
            </div>
            <p id="status-ajax-error" class="text-muted" role="status" hidden></p>
        </section>
    </div>

    <script>
        (() => {
            const form = document.getElementById('status-search-form');
            const searchInput = document.getElementById('status-search');
            const sortFieldInput = document.getElementById('status-sort-field');
            const sortDirectionInput = document.getElementById('status-sort-direction');
            const table = document.getElementById('status-table');
            const results = document.getElementById('status-results');
            const studentCount = document.getElementById('status-student-count');
            const errorMessage = document.getElementById('status-ajax-error');
            let sortField = sortFieldInput.value;
            let sortDirection = sortDirectionInput.value;
            let debounceTimeout;
            let activeRequest;

            const updateSortButtons = () => {
                table.querySelectorAll('[data-sort]').forEach((button) => {
                    const isActive = button.dataset.sort === sortField;
                    const directionLabel = sortDirection === 'asc' ? 'menaik' : 'menurun';

                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                    button.setAttribute('aria-label', `Urutkan ${button.dataset.sortLabel}${
                        isActive ? ` ${directionLabel}` : ''
                    }`);
                    button.querySelector('.status-sort-indicator').textContent = isActive ?
                        (sortDirection === 'asc' ? '↑' : '↓') :
                        '↕';
                    button.closest('th').setAttribute(
                        'aria-sort',
                        isActive ? (sortDirection === 'asc' ? 'ascending' : 'descending') : 'none',
                    );
                });

                sortFieldInput.value = sortField;
                sortDirectionInput.value = sortDirection;
            };

            const requestUrl = () => {
                const url = new URL(form.action, window.location.href);
                const search = searchInput.value.trim();

                if (search) {
                    url.searchParams.set('search', search);
                } else {
                    url.searchParams.delete('search');
                }

                url.searchParams.set('sort', sortField);
                url.searchParams.set('direction', sortDirection);

                return url;
            };

            const loadResults = async (updateHistory = true) => {
                activeRequest?.abort();

                const request = new AbortController();
                activeRequest = request;
                results.setAttribute('aria-busy', 'true');
                errorMessage.hidden = true;
                const url = requestUrl();

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                        signal: request.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`Status siswa gagal dimuat (${response.status}).`);
                    }

                    results.innerHTML = await response.text();
                    studentCount.textContent =
                        `Status Siswa (${results.querySelectorAll('tr.data-row').length})`;

                    if (updateHistory) {
                        window.history.replaceState({}, '', url);
                    }
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Gagal memuat status siswa.', error);
                    errorMessage.textContent = 'Gagal memuat data siswa. Silakan coba lagi.';
                    errorMessage.hidden = false;

                    if (typeof window.showToast === 'function') {
                        window.showToast(errorMessage.textContent, 'error');
                    }
                } finally {
                    if (activeRequest === request) {
                        activeRequest = null;
                        results.removeAttribute('aria-busy');
                    }
                }
            };

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimeout);
                loadResults();
            });

            searchInput.addEventListener('input', () => {
                window.clearTimeout(debounceTimeout);
                debounceTimeout = window.setTimeout(() => loadResults(), 300);
            });

            table.addEventListener('click', (event) => {
                const button = event.target.closest('[data-sort]');
                if (!button) {
                    return;
                }

                if (sortField === button.dataset.sort) {
                    sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    sortField = button.dataset.sort;
                    sortDirection = 'asc';
                }

                updateSortButtons();
                loadResults();
            });

            window.addEventListener('popstate', () => {
                const url = new URL(window.location.href);
                const requestedSort = url.searchParams.get('sort');
                const sortableColumns = ['nis', 'nisn', 'nama', 'kelas', 'status'];

                searchInput.value = url.searchParams.get('search') ?? '';
                sortField = sortableColumns.includes(requestedSort) ? requestedSort : 'nama';
                sortDirection = url.searchParams.get('direction') === 'desc' ? 'desc' : 'asc';
                updateSortButtons();
                loadResults(false);
            });

            updateSortButtons();
        })();
    </script>
@endsection
