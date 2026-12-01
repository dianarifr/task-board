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
@endsection
