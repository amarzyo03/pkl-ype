<form action="{{ isset($tugas) ? route('tugas.update', $tugas->id) : route('tugas.save') }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @if (isset($tugas))
        @method('PUT')
    @endif

        @push('styles')
        <style>
            .attachment-status {
                margin-top: 0.5rem;
            }

            .attachment-progress {
                background: var(--bg-muted);
                border-radius: 999px;
                height: 6px;
                overflow: hidden;
            }

            .attachment-progress-bar {
                background: var(--primary);
                border-radius: inherit;
                display: block;
                height: 100%;
                width: 36%;
            }

            .attachment-status.is-loading .attachment-progress-bar {
                animation: attachment-progress 0.9s ease-in-out infinite;
            }

            .attachment-status.is-ready .attachment-progress-bar,
            .attachment-status.is-error .attachment-progress-bar {
                animation: none;
                transform: none;
                width: 100%;
            }

            .attachment-status.is-ready .attachment-progress-bar {
                background: var(--success);
            }

            .attachment-status.is-error .attachment-progress-bar {
                background: var(--danger);
            }

            .attachment-feedback {
                align-items: center;
                color: var(--t-muted);
                display: flex;
                font-size: 12px;
                gap: 6px;
                margin-top: 6px;
                overflow-wrap: anywhere;
            }

            .attachment-status.is-ready .attachment-feedback {
                color: var(--success);
            }

            .attachment-status.is-error .attachment-feedback {
                color: var(--danger);
            }

            .attachment-check {
                display: none;
                flex: 0 0 auto;
            }

            .attachment-status.is-ready .attachment-check {
                display: inline-flex;
            }

            .attachment-check svg {
                fill: none;
                height: 16px;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 2.5;
                width: 16px;
            }

            @keyframes attachment-progress {
                from {
                    transform: translateX(-110%);
                }

                to {
                    transform: translateX(320%);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .attachment-status.is-loading .attachment-progress-bar {
                    animation: none;
                    width: 100%;
                }
            }
        </style>
        @endpush

    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Tugas · {{ isset($tugas) ? 'Edit' : 'Tambah' }}</span>
            <h1 class="hero-title">{{ isset($tugas) ? 'Ubah' : 'Tambah' }} <span class="accent">Tugas</span></h1>
            <p class="hero-sub">Kelola tugas yang diberikan guru kepada siswa.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('tugas') }}" class="btn btn--ghost">Batal</a>
            <button type="submit" class="btn btn--primary">
                {{ isset($tugas) ? 'Simpan Perubahan' : 'Simpan Tugas' }}
            </button>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Data tugas</span>
                    <h2 class="card-title">{{ isset($tugas) ? 'Ubah Tugas' : 'Tugas Baru' }}</h2>
                </div>
            </div>
            <div class="form-grid">
                <div class="field">
                    <label class="field-label" for="id_guru">Guru <span class="req">*</span></label>
                    <input type="hidden" class="input" id="id_guru" name="id_guru" value="{{ $guru->id }}">
                    <input type="text" class="input" value="{{ strtoupper($guru->nama) }}" readonly>
                </div>
                <div class="field">
                    <label class="field-label" for="mata_pelajaran">Mata Pelajaran</label>
                    <input id="mata_pelajaran" class="input" type="text"
                        value="{{ $mataPelajaran !== '' ? $mataPelajaran : 'Belum ada mata pelajaran' }}" readonly>
                </div>
                <div class="field">
                    <label class="field-label" for="tanggal">Tanggal <span class="req">*</span></label>
                    <input id="tanggal" class="input" type="date" name="tanggal"
                        value="{{ old('tanggal', isset($tugas) ? $tugas->tanggal->format('Y-m-d') : '') }}" required>
                    @error('tanggal')
                        <small role="alert">{{ $message }}</small>
                    @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="judul">Judul <span class="req">*</span></label>
                    <input id="judul" class="input" type="text" name="judul" maxlength="255"
                        value="{{ old('judul', $tugas->judul ?? '') }}" placeholder="Masukkan Judul Tugas" required>
                    @error('judul')
                        <small role="alert">{{ $message }}</small>
                    @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="file">Lampiran</label>
                    <input id="file" class="input" type="file" name="file"
                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                    <small class="text-muted">JPG, JPEG, PNG, atau PDF; maksimal 1 MB.</small>
                    <div id="attachmentStatus" class="attachment-status" role="status" aria-live="polite" hidden>
                        <div class="attachment-progress" aria-hidden="true">
                            <span class="attachment-progress-bar"></span>
                        </div>
                        <div class="attachment-feedback">
                            <span class="attachment-check" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                            <span id="attachmentStatusText"></span>
                        </div>
                    </div>
                    @if (isset($tugas) && $tugas->file)
                        <small>
                            Lampiran saat ini:
                            <a href="{{ route('tugas.file', $tugas->id) }}">{{ basename($tugas->file) }}</a>
                        </small>
                    @endif
                    @error('file')
                        <small role="alert">{{ $message }}</small>
                    @enderror
                </div>
                <div class="field" style="grid-column: 1 / -1">
                    <label class="field-label" for="deskripsi">Deskripsi <span class="req">*</span></label>
                    <textarea id="deskripsi" class="input" name="deskripsi" rows="8" required>{{ old('deskripsi', $tugas->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <small role="alert">{{ $message }}</small>
                    @enderror
                </div>
            </div>
        </section>
    </div>
    <script>
        const attachmentInput = document.getElementById('file');
        const attachmentStatus = document.getElementById('attachmentStatus');
        const attachmentStatusText = document.getElementById('attachmentStatusText');
        let attachmentReader = null;
        let attachmentSelection = 0;

        attachmentInput.addEventListener('change', function() {
            const file = attachmentInput.files[0];
            const currentSelection = ++attachmentSelection;

            if (attachmentReader !== null) {
                attachmentReader.abort();
                attachmentReader = null;
            }

            attachmentStatus.className = 'attachment-status';

            if (!file) {
                attachmentStatus.hidden = true;
                return;
            }

            attachmentStatus.hidden = false;

            const fileExtension = file.name.split('.').pop().toLowerCase();
            const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

            if (!allowedExtensions.includes(fileExtension) || file.size > 1024 * 1024) {
                attachmentStatus.classList.add('is-error');
                attachmentStatusText.textContent = file.size > 1024 * 1024 ?
                    'Ukuran file melebihi 1 MB.' :
                    'Format file harus JPG, JPEG, PNG, atau PDF.';
                return;
            }

            attachmentStatus.classList.add('is-loading');
            attachmentStatusText.textContent = 'Memeriksa file...';

            const reader = new FileReader();
            const startedAt = Date.now();
            attachmentReader = reader;

            reader.addEventListener('load', function() {
                const finishChecking = function() {
                    if (currentSelection !== attachmentSelection) {
                        return;
                    }

                    attachmentStatus.classList.remove('is-loading');
                    attachmentStatus.classList.add('is-ready');
                    attachmentStatusText.textContent = 'File siap: ' + file.name;
                    attachmentReader = null;
                };

                window.setTimeout(finishChecking, Math.max(0, 450 - (Date.now() - startedAt)));
            });

            reader.addEventListener('error', function() {
                if (currentSelection !== attachmentSelection) {
                    return;
                }

                attachmentStatus.classList.remove('is-loading');
                attachmentStatus.classList.add('is-error');
                attachmentStatusText.textContent = 'File gagal dibaca. Silakan pilih ulang.';
                attachmentReader = null;
            });

            reader.readAsArrayBuffer(file);
        });
    </script>
</form>
