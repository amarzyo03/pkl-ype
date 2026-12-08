@extends('app')
@section('content')
    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Guru · Jurnal</span>
            <h1 class="hero-title">Monitoring <span class="accent">Jurnal Siswa</span></h1>
            <p class="hero-sub">Pantau kegiatan siswa dari DUDI bimbingan Anda.</p>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <form id="guru-jurnal-filter" action="{{ route('userGuru.jurnal') }}" method="GET" class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:420px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input class="input" type="search" id="jurnal-search" name="search"
                            placeholder="Cari tanggal, siswa, kelas, DUDI, atau kegiatan..." value="{{ $search }}">
                    </div>
                    <input type="hidden" id="jurnal-sort" name="sort" value="{{ $sort }}">
                    <input type="hidden" id="jurnal-direction" name="direction" value="{{ $direction }}">
                    <button class="btn btn--ghost" type="submit">Cari</button>
                </div>
            </form>

            <div id="guru-jurnal-results" aria-live="polite">
                @include('userGuru.jurnal._results')
            </div>

            <p id="guru-jurnal-error" class="text-muted" role="status" hidden></p>
        </section>
    </div>

    <script>
        (() => {
            const form = document.getElementById('guru-jurnal-filter');
            const searchInput = document.getElementById('jurnal-search');
            const sortInput = document.getElementById('jurnal-sort');
            const directionInput = document.getElementById('jurnal-direction');
            const results = document.getElementById('guru-jurnal-results');
            const errorMessage = document.getElementById('guru-jurnal-error');
            let sort = sortInput.value;
            let direction = directionInput.value;
            let debounceTimeout;
            let activeRequest;

            const updateSortInputs = () => {
                sortInput.value = sort;
                directionInput.value = direction;
            };

            const loadJurnal = async (updateHistory = true) => {
                activeRequest?.abort();

                const request = new AbortController();
                activeRequest = request;
                results.setAttribute('aria-busy', 'true');
                errorMessage.hidden = true;

                const url = new URL(form.action, window.location.href);
                const search = searchInput.value.trim();

                if (search) {
                    url.searchParams.set('search', search);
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
                        throw new Error(`Jurnal gagal dimuat (${response.status}).`);
                    }

                    results.innerHTML = await response.text();

                    if (updateHistory) {
                        window.history.replaceState({}, '', url);
                    }
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Gagal memuat daftar jurnal.', error);
                    errorMessage.textContent = 'Gagal memuat data jurnal. Silakan coba lagi.';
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
                loadJurnal();
            });

            searchInput.addEventListener('input', () => {
                window.clearTimeout(debounceTimeout);
                debounceTimeout = window.setTimeout(() => loadJurnal(), 300);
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
                loadJurnal();
            });

            window.addEventListener('popstate', () => {
                window.clearTimeout(debounceTimeout);
                const url = new URL(window.location.href);
                const sortableColumns = ['tanggal', 'nama', 'kelas', 'dudi', 'kegiatan'];
                const requestedSort = url.searchParams.get('sort');

                searchInput.value = url.searchParams.get('search') ?? '';
                sort = sortableColumns.includes(requestedSort) ? requestedSort : 'tanggal';
                direction = url.searchParams.get('direction') === 'asc' ? 'asc' : 'desc';
                updateSortInputs();
                loadJurnal(false);
            });

            updateSortInputs();
        })();
    </script>
@endsection
