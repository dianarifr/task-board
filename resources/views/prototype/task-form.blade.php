@extends('layouts.app')

@section('title', ($mode === 'create' ? 'Task baru' : 'Edit task').' · Prototipe')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <a href="{{ route('prototype.board') }}" class="label transition-colors hover:text-ink">← {{ $board['name'] }}</a>
            <h1 class="mt-1 text-2xl">{{ $mode === 'create' ? 'Task baru' : 'Edit task' }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="chip">Status masuk: Pending</span>
            <a href="{{ $mode === 'edit' ? route('prototype.task') : route('prototype.board') }}" class="btn">Batal</a>
        </div>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    <form
        x-data
        @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: task belum disimpan.' })"
        class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px]"
    >
        <div class="min-w-0 space-y-4">
            <section class="panel">
                <div class="panel-head">
                    <h2 class="text-base">Judul & deskripsi</h2>
                    <span class="label">Wajib</span>
                </div>

                <div class="space-y-4 px-4 py-4">
                    <div>
                        <label for="title" class="label">Judul task</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            class="field mt-1"
                            maxlength="120"
                            required
                            value="{{ $task['title'] }}"
                            placeholder="mis. Susun struktur halaman utama"
                        >
                        <p class="mt-1 text-xs text-muted">Maksimal 120 karakter.</p>
                    </div>

                    <div>
                        <span class="label">Deskripsi</span>
                        <div class="mt-1 border border-line bg-surface">
                            <div class="flex flex-wrap gap-1 border-b border-line px-2 py-2" aria-hidden="true">
                                @foreach (['B', 'I', 'U', '• Daftar', '1. Daftar', 'Tautan'] as $toolbarItem)
                                    <span class="chip">{{ $toolbarItem }}</span>
                                @endforeach
                            </div>

                            <label for="description" class="sr-only">Deskripsi task</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="10"
                                maxlength="20000"
                                class="block w-full border-0 bg-transparent px-3 py-3 text-sm text-ink"
                                placeholder="Tulis konteks, hasil yang diharapkan, atau tautan referensi."
                            >{{ $task['description'] }}</textarea>
                        </div>
                        <p class="mt-1 text-xs text-muted">HTML disanitasi di server. Maksimal 20.000 karakter.</p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-4 lg:sticky lg:top-6 lg:self-start">
            <section class="panel">
                <div class="panel-head">
                    <h2 class="text-base">Detail</h2>
                </div>

                <div class="space-y-4 px-4 py-4">
                    <div>
                        <label for="priority" class="label">Prioritas</label>
                        <select id="priority" name="priority" class="field mt-1">
                            <option value="">Tanpa prioritas</option>
                            @foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $value => $label)
                                <option value="{{ $value }}" @selected($task['priority'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="start_date" class="label">Mulai</label>
                            <input id="start_date" name="start_date" type="date" class="field mt-1" value="{{ $task['start_date'] }}">
                        </div>

                        <div>
                            <label for="due_date" class="label">Deadline</label>
                            <input id="due_date" name="due_date" type="date" class="field mt-1" value="{{ $task['due_date'] }}">
                        </div>
                    </div>

                    <div class="border-t border-line pt-3">
                        <p class="label">Status</p>
                        <p class="mt-1 text-sm">{{ $mode === 'create' ? 'Pending (intake)' : 'Progress' }}</p>
                        <p class="mt-0.5 text-xs text-muted">
                            {{ $mode === 'create' ? 'Task baru selalu masuk status intake, bukan berdasarkan posisi.' : 'Status hanya berubah lewat menu pindah status.' }}
                        </p>
                    </div>

                    <fieldset class="border-t border-line pt-3">
                        <legend class="label">Tag</legend>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($tags as $tag)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 border border-line p-1 transition-colors has-[:checked]:border-line-strong has-[:checked]:bg-surface-alt">
                                    <input
                                        type="checkbox"
                                        name="tags[]"
                                        value="{{ $tag['name'] }}"
                                        @checked(in_array($tag['name'], $task['tag_names'], true))
                                        class="size-3.5 accent-[var(--accent)]"
                                    >
                                    <span class="tag-chip" data-tag="{{ $tag['color'] }}">{{ $tag['name'] }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-1 text-xs text-muted">Hanya tag dari board ini yang bisa dipasang.</p>
                    </fieldset>
                </div>
            </section>

            <section class="panel p-4">
                <button type="submit" class="btn btn-primary w-full">
                    {{ $mode === 'create' ? 'Simpan task' : 'Simpan perubahan' }}
                </button>
                <a href="{{ route('prototype.board') }}" class="btn mt-2 w-full">Kembali ke board</a>
                <p class="mt-3 text-xs text-muted">Prototipe: tidak ada data yang dikirim ke server.</p>
            </section>
        </aside>
    </form>

    @include('prototype._toast')
@endsection