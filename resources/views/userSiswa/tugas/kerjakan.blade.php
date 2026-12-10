@extends('app')
@section('content')
    <style>
        .task-attachment-link {
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--t-base);
            display: flex;
            gap: 14px;
            max-width: 420px;
            padding: 16px;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .task-attachment-link:hover {
            background-color: var(--bg-hover);
            border-color: var(--primary-light);
        }

        .task-attachment-file-icon {
            align-items: center;
            background: var(--primary-soft);
            border-radius: 8px;
            color: var(--primary);
            display: flex;
            flex: 0 0 42px;
            height: 48px;
            justify-content: center;
        }

        .task-attachment-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .task-attachment-name {
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .task-attachment-type {
            color: var(--t-muted);
            font-size: 0.875rem;
        }

        .task-attachment-download {
            color: var(--t-muted);
            flex: 0 0 22px;
        }

        .task-actions {
            display: flex;
            gap: 12px;
            margin-top: 0.5rem;
        }

        .task-actions form {
            margin: 0;
        }

        .task-file-status[hidden] {
            display: none;
        }

        .task-file-status {
            color: var(--t-muted);
            display: flex;
            flex-direction: column;
            font-size: 12px;
            gap: 8px;
            margin-top: 8px;
        }

        .task-file-progress {
            background: var(--bg-muted);
            border-radius: 999px;
            height: 7px;
            overflow: hidden;
            width: 100%;
        }

        .task-file-progress-bar {
            background: var(--primary);
            border-radius: inherit;
            height: 100%;
            width: 0;
        }

        .task-file-status.is-loading .task-file-progress-bar {
            animation: task-file-progress 1s ease-in-out infinite;
            width: 38%;
        }

        .task-file-status.is-ready .task-file-progress-bar {
            background: var(--success);
            width: 100%;
        }

        .task-file-status.is-error .task-file-progress-bar {
            background: var(--danger);
            width: 100%;
        }

        .task-file-status-message {
            align-items: center;
            display: flex;
            gap: 6px;
            overflow-wrap: anywhere;
        }

        .task-file-check {
            color: var(--success);
            display: none;
            flex: 0 0 16px;
            height: 16px;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 2;
            width: 16px;
        }

        .task-file-status.is-ready .task-file-check {
            display: block;
        }

        .task-file-status.is-error {
            color: var(--danger);
        }

        @keyframes task-file-progress {
            from {
                transform: translateX(-110%);
            }

            to {
                transform: translateX(265%);
            }
        }

        @media (max-width: 720px) {
            .task-actions {
                flex-direction: column;
            }

            .task-actions .btn {
                width: 100%;
            }
        }
    </style>

    <section class="hero">
        <div class="hero-text">
            <span class="eyebrow">Siswa · Tugas</span>
            <h1 class="hero-title">Kerjakan <span class="accent">Tugas</span></h1>
            <p class="hero-sub">Isi nama siswa dan unggah jawaban tugas dalam format JPG, JPEG, PNG, atau PDF.</p>
        </div>
        <div class="hero-actions">
            <a href="#" class="btn btn--ghost">Kembali</a>
        </div>
    </section>

    <div class="grid">
        <section class="col-12 card">
            <div class="card-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Informasi pengumpulan</span>
                    <h2 class="card-title">{{ $tugas->judul }}</h2>
                </div>
            </div>

            <form id="taskSubmissionForm" action="{{ route('userSiswa.tugas.kerjakan.attempt', $tugas->id) }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="field-label" for="nama">Siswa<span class="req">*</span></label>
                        <input class="input" type="hidden" id="nama" name="nama" value="{{ $siswa->id }}">
                        <input class="input" type="text" value="{{ ucwords($siswa->nama) }}" readonly>
                    </div>

                    <div class="field">
                        <label class="field-label" for="nama_guru">Guru</label>
                        <input class="input" type="hidden" id="nama" name="id_guru" value="{{ $siswa->id }}">
                        <input class="input" type="text" value="{{ ucwords($tugas->guru->nama) }}" readonly>
                    </div>

                    <div class="field">
                        <label class="field-label" for="mata_pelajaran">Mata Pelajaran</label>
                        <input id="mata_pelajaran" class="input" type="text" name="mata_pelajaran"
                            value="{{ $tugas->mapel?->nama ?? 'Mata pelajaran tidak tersedia' }}" readonly>
                    </div>

                    <div class="field">
                        <label class="field-label" for="judul">Judul Tugas</label>
                        <input id="judul" class="input" type="text" value="{{ ucwords($tugas->judul) }}" readonly>
                    </div>

                    <div class="field">
                        <label class="field-label" for="status">Status Tugas</label>
                        <input id="status" class="input" type="text"
                            value="{{ $tugas_status?->status === 'dikerjakan' ? 'Sudah dikerjakan' : 'Belum dikerjakan' }}"
                            readonly>
                    </div>

                    <div class="field">
                        <label class="field-label" for="deskripsi">Deskripsi Tugas</label>
                        <textarea id="deskripsi" class="input" rows="1" readonly>{{ ucfirst($tugas->deskripsi) }}</textarea>
                    </div>
                    
                    <div class="field">
                        <label class="field-label" for="file">
                            Upload File Pengerjaan Tugas (JPG, JPEG, PNG, PDF)
                            <span class="req">*</span>
                        </label>
                        <input id="file" class="input" type="file" name="file"
                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                            style="padding: 1rem 1rem 1rem 1rem"
                            {{ $tugas_status?->status === 'dikerjakan' ? '' : 'required' }}
                            {{ $tugas_status?->status === 'dikerjakan' ? 'disabled' : '' }}>
                        <small
                            class="text-muted">{{ $tugas_status?->status === 'dikerjakan' ? 'Terima kasih telah mengerjakan tugas' : 'Format JPG, JPEG, PNG, atau PDF. Ukuran maksimal 1 MB.' }}</small>
                        <div id="task-file-status" class="task-file-status" role="status" aria-live="polite" hidden>
                            <div id="task-file-progress" class="task-file-progress" role="progressbar"
                                aria-label="Persiapan file" aria-valuemin="0" aria-valuemax="100">
                                <div class="task-file-progress-bar"></div>
                            </div>
                            <div class="task-file-status-message">
                                <svg class="task-file-check" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="m4 10 4 4 8-8" />
                                </svg>
                                <span id="task-file-status-message"></span>
                            </div>
                        </div>
                        @error('file')
                            <small role="alert">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="field">
                        <span class="field-label">Download Tugas</span>
                        <a class="task-attachment-link" href="{{ asset('assets/static/tugas/' . $tugas->file) }}"
                            download="{{ $tugas->file }}" aria-label="Download lampiran tugas">
                            <span class="task-attachment-file-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="24" height="24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 2.75h8l4 4v14.5H6a2 2 0 0 1-2-2V4.75a2 2 0 0 1 2-2Z" stroke="currentColor"
                                        stroke-width="1.7" stroke-linejoin="round" />
                                    <path d="M14 2.75v4h4M7.5 15h9M7.5 18h6" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="task-attachment-info">
                                <span class="task-attachment-name">{{ ucwords($tugas->file) }}</span>
                                <span class="task-attachment-type">File lampiran</span>
                            </span>
                            <svg class="task-attachment-download" viewBox="0 0 24 24" width="22" height="22"
                                fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 3.75v11m0 0 4-4m-4 4-4-4M5 16.75v3.5h14v-3.5" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                    <div class="field">
                        <span class="field-label">File yang dikumpulkan</span>
                        @if ($tugas_status?->file)
                            <a class="task-attachment-link"
                                href="{{ asset('assets/static/tugas-pengumpulan/' . $tugas_status->file) }}"
                                download="{{ $tugas_status->file }}" aria-label="Download lampiran tugas">
                                <span class="task-attachment-file-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="24" height="24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 2.75h8l4 4v14.5H6a2 2 0 0 1-2-2V4.75a2 2 0 0 1 2-2Z"
                                            stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                        <path d="M14 2.75v4h4M7.5 15h9M7.5 18h6" stroke="currentColor" stroke-width="1.7"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <span class="task-attachment-info">
                                    <span class="task-attachment-name">{{ $tugas_status->file }}</span>
                                    <span class="task-attachment-type">File lampiran</span>
                                </span>
                                <svg class="task-attachment-download" viewBox="0 0 24 24" width="22" height="22"
                                    fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 3.75v11m0 0 4-4m-4 4-4-4M5 16.75v3.5h14v-3.5" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        @else
                            <span class="field-label">.:: <i>Belum ada tugas yang dikirim</i> ::.</span>
                        @endif
                    </div>
                </div>
            </form>
            <div class="task-actions">
                @if ($tugas_status?->status !== 'dikerjakan')
                    <button class="btn btn--primary" type="submit" form="taskSubmissionForm">Kirim Tugas</button>
                @endif
                @if ($tugas_status?->status === 'dikerjakan')
                    <form action="{{ route('userSiswa.tugas.kerjakan.cancel', $tugas->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_siswa" value="{{ $siswa->id }}">
                        <button class="btn btn--danger" type="submit">Batalkan Pengerjaan Tugas</button>
                    </form>
                @endif
            </div>
        </section>
    </div>

    <script>
        (() => {
            const form = document.getElementById('taskSubmissionForm');
            const fileInput = document.getElementById('file');
            const status = document.getElementById('task-file-status');
            const progress = document.getElementById('task-file-progress');
            const message = document.getElementById('task-file-status-message');
            const submitButton = document.querySelector('[form="taskSubmissionForm"][type="submit"]');
            const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
            let selectionId = 0;
            let activeReader;

            const setStatus = (state, text) => {
                status.hidden = false;
                status.classList.remove('is-loading', 'is-ready', 'is-error');
                status.classList.add(`is-${state}`);
                message.textContent = text;
                progress.removeAttribute('aria-valuenow');

                if (state === 'ready') {
                    progress.setAttribute('aria-valuenow', '100');
                }
            };

            fileInput.addEventListener('change', async () => {
                const currentSelectionId = ++selectionId;
                activeReader?.abort();

                const file = fileInput.files[0];
                if (!file) {
                    status.hidden = true;
                    submitButton.disabled = false;

                    return;
                }

                const extension = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(extension)) {
                    fileInput.value = '';
                    submitButton.disabled = false;
                    setStatus('error', 'Format file tidak didukung. Pilih JPG, JPEG, PNG, atau PDF.');

                    return;
                }

                if (file.size > 1024 * 1024) {
                    fileInput.value = '';
                    submitButton.disabled = false;
                    setStatus('error', 'Ukuran file melebihi batas maksimal 1 MB.');

                    return;
                }

                submitButton.disabled = true;
                setStatus('loading', 'Menyiapkan file…');

                const reader = new FileReader();
                activeReader = reader;

                try {
                    const reading = new Promise((resolve, reject) => {
                        reader.addEventListener('load', resolve, { once: true });
                        reader.addEventListener('error', () => {
                            reject(reader.error ?? new Error('File gagal dibaca.'));
                        }, { once: true });
                        reader.addEventListener('abort', () => {
                            reject(new DOMException('Pembacaan file dibatalkan.', 'AbortError'));
                        }, { once: true });
                        reader.readAsArrayBuffer(file);
                    });

                    await Promise.all([
                        reading,
                        new Promise((resolve) => window.setTimeout(resolve, 350)),
                    ]);

                    if (currentSelectionId !== selectionId) {
                        return;
                    }

                    const fileSize = file.size < 1024 ?
                        `${file.size} B` :
                        `${(file.size / 1024).toFixed(1)} KB`;

                    setStatus('ready', `File siap: ${file.name} (${fileSize})`);
                    submitButton.disabled = false;
                } catch (error) {
                    if (currentSelectionId !== selectionId || error.name === 'AbortError') {
                        return;
                    }

                    console.error('Gagal membaca file lampiran.', error);
                    setStatus('error', 'File gagal dibaca. Silakan pilih file lain.');
                    submitButton.disabled = false;
                } finally {
                    if (activeReader === reader) {
                        activeReader = null;
                    }
                }
            });

            form.addEventListener('submit', (event) => {
                if (fileInput.files.length > 0 && !status.classList.contains('is-ready')) {
                    event.preventDefault();
                }
            });
        })();
    </script>
@endsection
