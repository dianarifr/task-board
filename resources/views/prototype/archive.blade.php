@extends('layouts.app')

@section('title', 'Arsip · Prototipe')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('prototype.board') }}" class="label transition-colors hover:text-ink">← {{ $archive['board'] }}</a>
            <h1 class="mt-1 text-2xl">Arsip</h1>
        </div>
        <span class="chip">{{ count($archive['tasks']) }} task</span>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    <p class="mb-4 max-w-prose text-sm text-ink-soft">
        Task di arsip tidak tampil di board, tetapi sub task dan lampirannya tetap tersimpan.
    </p>

    <ul class="divide-y divide-line border border-line bg-surface">
        @foreach ($archive['tasks'] as $task)
            <li class="flex flex-wrap items-start justify-between gap-4 px-4 py-4">
                <div class="min-w-0 flex-1">
                    <h2 class="text-sm font-medium leading-snug">{{ $task['title'] }}</h2>

                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1.5">
                        <span class="chip">{{ $task['status'] }}</span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.1em] text-muted">arsip {{ $task['archived'] }}</span>
                        <span class="count-badge">{{ $task['progress']['done'] }}/{{ $task['progress']['total'] }}</span>

                        @foreach ($task['tags'] as $tag)
                            <span class="tag-chip" data-tag="{{ $tag['color'] }}">{{ $tag['name'] }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="flex shrink-0 gap-2">
                    <button
                        type="button"
                        class="btn"
                        aria-haspopup="dialog"
                        onclick="document.getElementById('restore-archive').showModal()"
                    >Pulihkan</button>

                    <button
                        type="button"
                        class="btn text-danger"
                        aria-haspopup="dialog"
                        onclick="document.getElementById('delete-archive').showModal()"
                    >Hapus permanen</button>
                </div>
            </li>
        @endforeach
    </ul>

    <dialog
        id="restore-archive"
        class="w-[min(30rem,calc(100vw-2rem))] rounded-panel border border-line bg-surface p-0 text-ink backdrop:bg-black/40"
    >
        <form method="dialog" class="p-5">
            <h2 class="text-lg">Pulihkan task?</h2>
            <p class="mt-2 text-sm text-ink-soft">
                Task kembali ke status asalnya dan ditempatkan di urutan paling akhir.
            </p>
            <div class="mt-4 flex justify-end gap-2">
                <button class="btn" value="cancel">Batal</button>
                <button class="btn btn-primary" value="confirm" aria-disabled="true" title="Belum aktif di prototipe">Pulihkan</button>
            </div>
        </form>
    </dialog>

    <dialog
        id="delete-archive"
        class="w-[min(30rem,calc(100vw-2rem))] rounded-panel border border-line bg-surface p-0 text-ink backdrop:bg-black/40"
    >
        <form method="dialog" class="p-5">
            <h2 class="text-lg">Hapus permanen?</h2>
            <p class="mt-2 text-sm text-ink-soft">
                Task, sub task, dan lampirannya akan dihapus dari database dan penyimpanan. Tindakan ini tidak bisa dibatalkan.
            </p>
            <div class="mt-4 flex justify-end gap-2">
                <button class="btn" value="cancel">Batal</button>
                <button class="btn btn-primary" value="confirm" aria-disabled="true" title="Belum aktif di prototipe">Hapus permanen</button>
            </div>
        </form>
    </dialog>
@endsection
