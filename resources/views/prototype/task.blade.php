@extends('layouts.app')

@section('title', $task['title'].' · Prototipe')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('prototype.board') }}" class="label transition-colors hover:text-ink">← {{ $task['board'] }}</a>
            <h1 class="mt-1 text-2xl leading-tight">{{ $task['title'] }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="chip">{{ $task['status'] }}</span>
            <span class="chip">{{ $task['progress']['done'] }}/{{ $task['progress']['total'] }} sub task</span>
            <a href="{{ route('prototype.task.edit') }}" class="btn">Edit task</a>
        </div>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    {{-- Deskripsi di bawah ini statis, bukan input pengguna. --}}
    <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">
        <div class="min-w-0 space-y-4">
            <section class="panel">
                <div class="panel-head">
                    <h2 class="text-base">Deskripsi</h2>
                    <span class="label">Editor Trix</span>
                </div>

                <div class="px-4 py-4">
                    <div class="mb-3 flex flex-wrap gap-1 border-b border-line pb-3" aria-hidden="true">
                        @foreach (['B', 'I', 'U', '• Daftar', '1. Daftar', 'Tautan'] as $toolbarItem)
                            <span class="chip">{{ $toolbarItem }}</span>
                        @endforeach
                    </div>

                    <div class="text-sm leading-relaxed text-ink-soft [&_li]:ml-4 [&_li]:list-disc [&_p]:mb-2">
                        {!! $task['description'] !!}
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2 class="text-base">Sub task</h2>
                        <p class="mt-0.5 text-xs text-muted">Centang saat pekerjaan kecil selesai.</p>
                    </div>
                    <span class="count-badge">{{ $task['progress']['done'] }}/{{ $task['progress']['total'] }}</span>
                </div>

                <ul
                    x-data
                    @change="$dispatch('prototype-toast', { text: 'Prototipe: status sub task belum disimpan.' })"
                    class="divide-y divide-line"
                >
                    @foreach ($task['subtasks'] as $subtask)
                        <li class="flex items-start gap-3 px-4 py-3">
                            <input
                                type="checkbox"
                                @checked($subtask['is_done'])
                                class="mt-1 size-4 shrink-0 accent-[var(--accent)]"
                                aria-label="Tandai {{ $subtask['title'] }}"
                            >

                            <div class="min-w-0 flex-1">
                                <p @class([
                                    'text-sm font-medium leading-snug',
                                    'text-muted line-through' => $subtask['is_done'],
                                ])>{{ $subtask['title'] }}</p>

                                @if ($subtask['description'] !== null)
                                    <p class="mt-0.5 text-xs text-muted">{{ $subtask['description'] }}</p>
                                @endif

                                <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                    @if ($subtask['due'] !== null)
                                        <span class="due-chip" data-state="{{ $subtask['due']['state'] }}">{{ $subtask['due']['label'] }}</span>
                                    @endif

                                    @if ($subtask['url'] !== null)
                                        <span class="chip">tautan</span>
                                    @endif

                                    @foreach ($subtask['attachments'] as $attachment)
                                        <span class="chip">Lampiran · {{ $attachment['name'] }} · {{ $attachment['size'] }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <button
                                type="button"
                                class="btn btn-icon shrink-0"
                                aria-label="Edit sub task {{ $subtask['title'] }}"
                                aria-haspopup="dialog"
                                onclick="document.getElementById('subtask-edit-{{ $loop->index }}').showModal()"
                            >⋯</button>
                        </li>
                    @endforeach
                </ul>

                <div class="border-t border-line p-4">
                    <button
                        type="button"
                        class="w-full border border-dashed border-line px-3 py-2 text-left text-xs text-muted transition-colors hover:border-line-strong hover:text-ink"
                        aria-haspopup="dialog"
                        onclick="document.getElementById('subtask-create').showModal()"
                    >+ Tambah sub task</button>
                </div>
            </section>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-6 lg:self-start">
            <section class="panel">
                <div class="panel-head">
                    <h2 class="text-base">Detail</h2>
                </div>

                <dl class="divide-y divide-line px-4">
                    <div class="flex items-start justify-between gap-3 py-3">
                        <dt class="label pt-1">Status</dt>
                        <dd class="text-right">
                            <p class="text-sm">{{ $task['status'] }}</p>
                            <button
                                type="button"
                                class="btn btn-quiet mt-1"
                                aria-haspopup="dialog"
                                onclick="document.getElementById('move-task').showModal()"
                            >Pindah ke status</button>
                        </dd>
                    </div>

                    <div class="flex items-start justify-between gap-3 py-3">
                        <dt class="label pt-1">Prioritas</dt>
                        <dd><span class="chip">{{ $task['priority'] }}</span></dd>
                    </div>

                    <div class="flex items-start justify-between gap-3 py-3">
                        <dt class="label pt-1">Mulai</dt>
                        <dd class="text-sm">{{ $task['start'] }}</dd>
                    </div>

                    <div class="flex items-start justify-between gap-3 py-3">
                        <dt class="label pt-1">Deadline</dt>
                        <dd><span class="due-chip" data-state="{{ $task['due']['state'] }}">{{ $task['due']['label'] }}</span></dd>
                    </div>

                    <div class="flex items-start justify-between gap-3 py-3">
                        <dt class="label pt-1">Tag</dt>
                        <dd class="flex flex-wrap justify-end gap-1">
                            @foreach ($task['tags'] as $tag)
                                <span class="tag-chip" data-tag="{{ $tag['color'] }}">{{ $tag['name'] }}</span>
                            @endforeach
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2 class="text-base">Aksi</h2>
                </div>

                <div x-data class="flex flex-col gap-2 p-4">
                    <button
                        type="button"
                        class="btn justify-start"
                        @click="$dispatch('prototype-toast', { text: 'Prototipe: task belum diduplikat.' })"
                    >Duplikat task</button>
                    <button
                        type="button"
                        class="btn justify-start"
                        @click="$dispatch('prototype-toast', { text: 'Prototipe: task belum diarsipkan.' })"
                    >Arsipkan task</button>
                    <button
                        type="button"
                        class="btn justify-start text-danger"
                        aria-haspopup="dialog"
                        onclick="document.getElementById('delete-task').showModal()"
                    >Hapus task</button>
                </div>
            </section>
        </aside>
    </div>

    @include('prototype._dialog-subtask', [
        'dialogId' => 'subtask-create',
        'title' => 'Tambah sub task',
        'subtask' => null,
        'submitText' => 'Tambah sub task',
    ])

    @foreach ($task['subtasks'] as $subtask)
        @include('prototype._dialog-subtask', [
            'dialogId' => 'subtask-edit-'.$loop->index,
            'title' => 'Edit sub task',
            'subtask' => $subtask,
            'submitText' => 'Simpan sub task',
        ])
    @endforeach

    <dialog id="move-task" class="dialog">
        <form
            x-data
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: status task belum diubah.' }); $el.closest('dialog').close()"
            class="p-5"
        >
            <h2 class="text-lg">Pindah ke status</h2>
            <p class="mt-1 text-sm text-muted">Drag tetap nonaktif saat filter aktif. Menu ini jadi jalur alternatif.</p>

            <div class="mt-3 space-y-1">
                @foreach ($task['statuses'] as $status)
                    <label class="flex cursor-pointer items-center gap-2 border border-line px-3 py-2 text-sm has-[:checked]:border-line-strong has-[:checked]:bg-surface-alt">
                        <input
                            type="radio"
                            name="status"
                            value="{{ $status['name'] }}"
                            @checked($status['name'] === $task['status'])
                            class="size-4 accent-[var(--accent)]"
                        >
                        <span>{{ $status['name'] }}</span>
                        @if ($status['role'] !== null)
                            <span class="chip ml-auto">{{ $status['role'] }}</span>
                        @endif
                    </label>
                @endforeach
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="btn btn-primary">Pindah</button>
            </div>
        </form>
    </dialog>

    <dialog id="delete-task" class="dialog">
        <form
            x-data
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: task belum dihapus.' }); $el.closest('dialog').close()"
            class="p-5"
        >
            <h2 class="text-lg">Hapus task ini?</h2>
            <p class="mt-2 text-sm text-ink-soft">
                Semua sub task dan lampiran ikut terhapus. Tindakan ini tidak bisa dibatalkan.
            </p>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="btn btn-primary">Hapus</button>
            </div>
        </form>
    </dialog>

    @include('prototype._toast')
@endsection