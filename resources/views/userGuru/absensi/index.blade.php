@extends('app')
@push('styles')
    <style>
        @media (max-width: 720px) {
            #guru-absensi-filter .data-toolbar-left {
                align-items: stretch;
                display: grid;
                grid-template-columns: minmax(0, 1fr);
            }

            #guru-absensi-filter .field,
            #guru-absensi-filter .btn {
                width: 100%;
            }

            #guru-absensi-filter .btn {
                justify-content: center;
            }
        }
    </style>
@endpush
@section('content')
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Guru · Absensi</span>
            <h1 class="hero-title">Daftar <span class="accent">Absensi</span></h1>
            <p class="hero-sub">Pantau absensi siswa dari DUDI bimbingan Anda.</p>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <form id="guru-absensi-filter" action="{{ route('userGuru.absensi') }}" method="GET" class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="field">
                        <label class="field-label" for="absensi-tanggal">Tanggal absensi</label>
                        <input class="input" type="date" id="absensi-tanggal" name="tanggal" value="{{ $tanggal }}">
                    </div>
                    <div class="field" style="flex:1">
                        <label class="field-label" for="absensi-search">Cari absensi</label>
                        <input class="input" type="search" id="absensi-search" name="search"
                            placeholder="Cari nama, kelas, DUDI, status, atau tanggal..." value="{{ $search }}">
                    </div>
                    <input type="hidden" id="absensi-sort" name="sort" value="{{ $sort }}">
                    <input type="hidden" id="absensi-direction" name="direction" value="{{ $direction }}">
                    <button class="btn btn--ghost" type="submit">Tampilkan</button>
                </div>
            </form>

            <div id="guru-absensi-results" aria-live="polite">
                @include('userGuru.absensi._results', ['absensi' => $absensi, 'tanggal' => $tanggal])
            </div>

            <p id="guru-absensi-error" class="text-muted" role="status" hidden></p>
        </section>
    </div>

    <script>
        (() => {
            const form = document.getElementById('guru-absensi-filter');
            const dateInput = document.getElementById('absensi-tanggal');
            const searchInput = document.getElementById('absensi-search');
            const sortInput = document.getElementById('absensi-sort');
            const directionInput = document.getElementById('absensi-direction');
            const results = document.getElementById('guru-absensi-results');
            const errorMessage = document.getElementById('guru-absensi-error');
            let activeRequest;
            let sort = sortInput.value;
            let direction = directionInput.value;
            let debounceTimeout;

            const updateSortInputs = () => {
                sortInput.value = sort;
                directionInput.value = direction;
            };

            const loadAttendance = async (updateHistory = true) => {
                activeRequest?.abort();
                const request = new AbortController();
                activeRequest = request;
                results.setAttribute('aria-busy', 'true');
                errorMessage.hidden = true;

                const url = new URL(form.action, window.location.href);
                if (dateInput.value) {
                    url.searchParams.set('tanggal', dateInput.value);
                } else {
                    url.searchParams.delete('tanggal');
                }
                if (searchInput.value.trim()) {
                    url.searchParams.set('search', searchInput.value.trim());
                } else {
                    url.searchParams.delete('search');
                }
                url.searchParams.set('sort', sort);
                url.searchParams.set('direction', direction);

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                        signal: request.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`Absensi gagal dimuat (${response.status}).`);
                    }

                    results.innerHTML = await response.text();

                    if (updateHistory) {
                        window.history.replaceState({}, '', url);
                    }
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Gagal memuat daftar absensi.', error);
                    errorMessage.textContent = 'Gagal memuat data absensi. Silakan coba lagi.';
                    errorMessage.hidden = false;
                    window.showToast(errorMessage.textContent, 'error');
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
                loadAttendance();
            });

            dateInput.addEventListener('change', () => {
                window.clearTimeout(debounceTimeout);
                loadAttendance();
            });

            searchInput.addEventListener('input', () => {
                window.clearTimeout(debounceTimeout);
                debounceTimeout = window.setTimeout(() => loadAttendance(), 300);
            });

            results.addEventListener('click', (event) => {
                const button = event.target.closest('[data-sort]');
                if (!button) {
                    return;
                }

                if (sort === button.dataset.sort) {
                    direction = direction === 'asc' ? 'desc' : 'asc';
                } else {
                    sort = button.dataset.sort;
                    direction = 'asc';
                }

                updateSortInputs();
                loadAttendance();
            });

            window.addEventListener('popstate', () => {
                window.clearTimeout(debounceTimeout);
                const url = new URL(window.location.href);
                dateInput.value = url.searchParams.get('tanggal') ?? '';
                searchInput.value = url.searchParams.get('search') ?? '';
                const sortableColumns = ['tanggal', 'nama', 'kelas', 'dudi', 'status'];
                const requestedSort = url.searchParams.get('sort');
                sort = sortableColumns.includes(requestedSort) ? requestedSort : 'tanggal';
                direction = url.searchParams.get('direction') === 'asc' ? 'asc' : 'desc';
                updateSortInputs();
                loadAttendance(false);
            });

            updateSortInputs();
        })();
    </script>
@endsection
