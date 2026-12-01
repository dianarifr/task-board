@extends('layouts.app')

@section('title', 'State wajib · Prototipe')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('prototype.board') }}" class="label transition-colors hover:text-ink">← Prototipe board</a>
            <h1 class="mt-1 text-2xl">State wajib</h1>
        </div>
        <span class="chip">Kosong · Memuat · Error · Progres</span>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    <div class="grid gap-4 md:grid-cols-2">
        <section class="panel">
            <div class="panel-head">
                <h2 class="text-base">Board kosong</h2>
                <span class="label">Empty</span>
            </div>
            <div class="px-4 py-8 text-center">
                <p class="font-serif text-lg">Belum ada board</p>
                <p class="mx-auto mt-1 max-w-xs text-sm text-muted">Board pertama otomatis berisi kolom Pending, Progress, dan Selesai.</p>
                <button type="button" class="btn btn-primary mt-4" aria-disabled="true" title="Belum aktif di prototipe">Buat board</button>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="text-base">Arsip kosong</h2>
                <span class="label">Empty</span>
            </div>
            <div class="px-4 py-8 text-center">
                <p class="font-serif text-lg">Arsip masih kosong</p>
                <p class="mx-auto mt-1 max-w-xs text-sm text-muted">Task yang diarsipkan akan muncul di sini dan bisa dipulihkan.</p>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="text-base">Pencarian kosong</h2>
                <span class="label">Empty</span>
            </div>
            <div class="px-4 py-6">
                <label for="prototype-search" class="label">Cari task</label>
                <input
                    id="prototype-search"
                    type="search"
                    class="field mt-1"
                    placeholder="mis. wireframe"
                    value="wireframe hero"
                    disabled
                >
                <p class="mt-3 text-sm text-muted">Tidak ada task yang cocok. Coba kata kunci lain atau hapus filter.</p>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="text-base">Belum ada tag</h2>
                <span class="label">Empty</span>
            </div>
            <div class="px-4 py-6">
                <p class="text-sm text-muted">Tag belum dibuat untuk board ini. Tag baru muncul setelah ditambahkan ke task.</p>
                <div class="mt-4 border border-dashed border-line px-3 py-4 text-center text-xs text-muted">
                    Daftar tag kosong
                </div>
            </div>
        </section>

        <section class="panel" aria-busy="true">
            <div class="panel-head">
                <h2 class="text-base">Memuat</h2>
                <span class="label">Loading</span>
            </div>
            <div class="px-4 py-6">
                <p class="font-mono text-[11px] uppercase tracking-[0.12em] text-muted">Memuat</p>
                <div class="mt-4 space-y-2">
                    <div class="h-9 animate-pulse bg-surface-alt"></div>
                    <div class="h-9 animate-pulse bg-surface-alt"></div>
                    <div class="h-9 animate-pulse bg-surface-alt"></div>
                </div>
                <button type="button" class="btn mt-4" disabled>Muat ulang</button>
            </div>
        </section>

        <section class="panel border-danger">
            <div class="panel-head border-danger">
                <h2 class="text-base">Gagal memuat</h2>
                <span class="label">Error</span>
            </div>
            <div class="px-4 py-6">
                <p class="text-sm text-danger">Board gagal dimuat. Periksa koneksi lalu coba lagi.</p>
                <button type="button" class="btn mt-4" aria-disabled="true" title="Belum aktif di prototipe">Coba lagi</button>
            </div>
        </section>

        <section class="panel md:col-span-2" x-data>
            <div class="panel-head">
                <h2 class="text-base">Validasi form</h2>
                <span class="label">Error field</span>
            </div>

            <div class="grid gap-4 px-4 py-4 sm:grid-cols-2">
                <div>
                    <label for="error-title" class="label">Judul task</label>
                    <input
                        id="error-title"
                        type="text"
                        class="field mt-1 border-danger"
                        value=""
                        aria-invalid="true"
                        aria-describedby="error-title-message"
                    >
                    <p id="error-title-message" class="mt-1 text-xs text-danger">Judul wajib diisi.</p>
                </div>

                <div>
                    <span class="label">Tanggal</span>
                    <div class="mt-1 grid grid-cols-2 gap-2">
                        <input type="date" class="field border-danger" value="2026-12-05" aria-invalid="true" aria-label="Tanggal mulai">
                        <input type="date" class="field border-danger" value="2026-12-01" aria-invalid="true" aria-label="Deadline">
                    </div>
                    <p class="mt-1 text-xs text-danger">Deadline tidak boleh lebih awal dari tanggal mulai.</p>
                </div>

                <div>
                    <label for="error-url" class="label">URL sub task</label>
                    <input
                        id="error-url"
                        type="text"
                        class="field mt-1 border-danger"
                        value="ftp://example.com/file"
                        aria-invalid="true"
                        aria-describedby="error-url-message"
                    >
                    <p id="error-url-message" class="mt-1 text-xs text-danger">URL hanya boleh memakai http atau https.</p>
                </div>

                <div>
                    <label for="error-file" class="label">Lampiran</label>
                    <input id="error-file" type="file" class="mt-1 block w-full border border-danger bg-surface px-3 py-2 text-sm" aria-invalid="true">
                    <p class="mt-1 text-xs text-danger">File 12,4 MB melebihi batas 10 MB.</p>
                    <p class="mt-0.5 text-xs text-muted">Sisa kuota akun: 18,6 MB dari 200 MB.</p>
                </div>

                <div class="border border-danger px-3 py-3 sm:col-span-2">
                    <p class="text-sm font-medium text-danger">Kolom tidak bisa dihapus</p>
                    <p class="mt-1 text-xs text-ink-soft">
                        Kolom Progress masih berisi 2 task aktif dan 1 task arsip. Pindahkan atau hapus task dulu.
                    </p>
                </div>

                <div class="flex justify-end sm:col-span-2">
                    <button
                        type="button"
                        class="btn"
                        @click="$dispatch('prototype-toast', { text: 'Toast prototipe: perubahan tidak disimpan.' })"
                    >Coba toast</button>
                </div>
            </div>
        </section>

        <section class="panel md:col-span-2">
            <div class="panel-head">
                <h2 class="text-base">Progres sub task</h2>
                <span class="label">0/0 · 3/5 · 5/5</span>
            </div>
            <div class="grid gap-4 px-4 py-4 sm:grid-cols-3">
                @foreach ($progressExamples as $example)
                    @php
                        $percent = $example['total'] > 0 ? (int) round($example['done'] / $example['total'] * 100) : 0;
                    @endphp

                    <div class="border border-line bg-paper px-3 py-3">
                        <p class="text-sm font-medium">Progres {{ $example['done'] }}/{{ $example['total'] }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="count-badge">{{ $example['done'] }}/{{ $example['total'] }}</span>
                            @if ($example['total'] > 0)
                                <span class="progress-track" role="img" aria-label="Progres {{ $example['done'] }} dari {{ $example['total'] }}">
                                    <span class="progress-fill" style="width: {{ $percent }}%"></span>
                                </span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs text-muted">
                            {{ $example['total'] === 0 ? 'Tanpa bar saat belum ada sub task.' : 'Bar tipis mengikuti jumlah yang tercentang.' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel md:col-span-2">
            <div class="panel-head">
                <h2 class="text-base">Warna deadline</h2>
                <span class="label">Lewat · Dekat · Netral</span>
            </div>
            <div class="grid gap-4 px-4 py-4 sm:grid-cols-3">
                @foreach ($deadlineExamples as $example)
                    <div class="border border-line bg-paper px-3 py-3">
                        <p class="text-sm font-medium">{{ $example['title'] }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="due-chip" data-state="{{ $example['due']['state'] }}">{{ $example['due']['label'] }}</span>
                            @if ($example['overdue'])
                                <span class="font-mono text-[10px] uppercase tracking-[0.1em] text-danger">terlambat</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    @include('prototype._toast')
@endsection
