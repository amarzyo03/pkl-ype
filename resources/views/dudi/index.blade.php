@extends('app')
@section('content')
    <section class="hero">
        <div class="hero-text"><span class="eyebrow">Master · DUDI</span>
            <h1 class="hero-title">Data <span class="accent">DUDI</span></h1>
            <p class="hero-sub">Manajemen mitra dunia usaha dan dunia industri.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('dudi.import') }}" class="btn btn--ghost">Import</a>
            <details style="position:relative;">
                <summary class="btn"
                    style="background:#16a34a;border-color:#16a34a;color:#fff;cursor:pointer;list-style:none;">
                    Export
                </summary>
                <div
                    style="position:absolute;right:0;top:calc(100% + 8px);z-index:20;min-width:150px;padding:6px;border:1px solid var(--border);border-radius:10px;background:var(--bg-card);box-shadow:0 10px 24px rgba(15,23,42,.12);">
                    <a href="{{ route('dudi.export.pdf', ['search' => request('search')]) }}"
                        data-export-pdf
                        style="display:block;padding:9px 12px;border-radius:7px;color:var(--t-base);text-decoration:none;">
                        Download PDF
                    </a>
                    <a href="{{ route('dudi.export.excel', ['search' => request('search')]) }}"
                        data-export-excel
                        style="display:block;padding:9px 12px;border-radius:7px;color:var(--t-base);text-decoration:none;">
                        Download Excel
                    </a>
                </div>
            </details>
            <a href="{{ route('dudi.add') }}" class="btn btn--primary">Add DUDI</a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="data-toolbar">
                <div class="data-toolbar-left">
                    <div class="input-icon" style="flex:1;max-width:420px">
                        <span class="ico">
                            <svg viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </span>
                        <input id="dudi-search" class="input" type="search" name="search"
                            placeholder="Cari nama, PIC, jurusan, guru, atau ID..." value="{{ request('search', '') }}">
                    </div>
                </div>
            </div>

            <div class="table-responsive" tabindex="0" role="region" aria-label="Tabel data DUDI">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:32px">#</th>
                            <th>Nama DUDI</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>PIC</th>
                            <th>Jurusan</th>
                            <th>Guru Pembimbing</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="dudi-table-body">
                        @include('dudi.partials.dudi_rows', ['dudis' => $dudis])
                    </tbody>
                </table>
            </div>

            <div class="data-foot">
                <div class="data-foot-info" id="dudi-summary">
                    @include('dudi.partials.dudi_summary', ['dudis' => $dudis])
                </div>
                <div class="pager" id="dudi-pager">
                    @include('dudi.partials.dudi_pager', ['dudis' => $dudis])
                </div>
            </div>
        </section>
    </div>

    <script>
        const dudiIndexUrl = "{{ route('dudi') }}";
        const searchInput = document.getElementById('dudi-search');
        const tableBody = document.getElementById('dudi-table-body');
        const summaryContainer = document.getElementById('dudi-summary');
        const pagerContainer = document.getElementById('dudi-pager');
        const exportLinks = [
            document.querySelector('[data-export-pdf]'),
            document.querySelector('[data-export-excel]')
        ];

        function updateExportLinks() {
            const search = searchInput.value.trim();

            exportLinks.forEach(link => {
                const url = new URL(link.href, window.location.origin);

                if (search) {
                    url.searchParams.set('search', search);
                } else {
                    url.searchParams.delete('search');
                }

                link.href = url.toString();
            });
        }

        function buildQueryParams(page = 1) {
            const params = new URLSearchParams();
            const search = searchInput.value.trim();
            const perPage = document.querySelector('[data-per-page]')?.value || '15';

            if (search) {
                params.set('search', search);
            }

            params.set('perPage', perPage);
            params.set('page', page);
            params.set('ajax', '1');

            return params;
        }

        function updateList(page = 1) {
            const params = buildQueryParams(page);
            const url = `${dudiIndexUrl}?${params.toString()}`;

            fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    tableBody.innerHTML = data.rows;
                    summaryContainer.innerHTML = data.summary;
                    pagerContainer.innerHTML = data.pager;

                    const summaryUrl = new URL(dudiIndexUrl, window.location.origin);
                    summaryUrl.search = params.toString().replace(/&ajax=1/g, '');
                    history.replaceState({}, '', summaryUrl.toString().replace(window.location.origin, ''));
                })
                .catch(error => {
                    console.error(error);
                    window.showToast('Gagal memuat data DUDI. Silakan coba lagi.', 'error');
                });
        }

        let searchTimer;
        searchInput.addEventListener('input', function() {
            updateExportLinks();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => updateList(1), 300);
        });

        document.addEventListener('change', function(event) {
            if (event.target.matches('[data-per-page]')) {
                updateList(1);
            }
        });

        document.addEventListener('click', function(event) {
            const paginationButton = event.target.closest('[data-page]');
            if (!paginationButton) {
                return;
            }

            event.preventDefault();
            updateList(paginationButton.dataset.page);
        });
    </script>
@endsection
