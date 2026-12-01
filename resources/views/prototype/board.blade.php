@extends('layouts.app')

@section('title', 'Prototipe board · Task Board')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="label">Prototipe board</p>
            <h1 class="mt-1 text-2xl">{{ $board['name'] }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="chip">{{ count($board['columns']) }} kolom</span>
            <span class="chip">{{ collect($board['columns'])->sum(fn ($column) => count($column['tasks'])) }} task</span>
            <button type="button" class="btn" onclick="document.getElementById('board-new').showModal()">Board baru</button>
            <button type="button" class="btn btn-quiet" onclick="document.getElementById('board-settings').showModal()">Kelola board</button>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        @foreach ($board['filters'] as $filter)
            <button
                type="button"
                class="btn btn-quiet"
                aria-disabled="true"
                title="Filter belum aktif di prototipe"
            >{{ $filter }} <span aria-hidden="true">▾</span></button>
        @endforeach

        <span class="mx-1 hidden h-5 w-px bg-line sm:block" aria-hidden="true"></span>

        <a href="{{ route('prototype.archive') }}" class="btn btn-quiet">Arsip</a>
        <button type="button" class="btn btn-quiet" aria-disabled="true" title="Belum aktif di prototipe">Ekspor CSV</button>
        <button type="button" class="btn btn-quiet" onclick="document.getElementById('board-status').showModal()">Kelola kolom</button>
        <button type="button" class="btn btn-quiet" onclick="document.getElementById('board-tags').showModal()">Kelola tag</button>

        <a href="{{ route('prototype.task.create') }}" class="btn btn-primary ml-auto">Tambah task</a>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    <div class="relative flex snap-x gap-3 overflow-x-auto pb-2" role="list" aria-label="Kolom board prototipe">
        @foreach ($board['columns'] as $column)
            <section class="flex w-[17rem] shrink-0 snap-start flex-col border border-line bg-surface" role="listitem">
                <div class="flex items-center justify-between gap-2 border-b border-line px-3 py-2.5">
                    <h2 class="font-mono text-[11px] uppercase tracking-[0.12em] text-muted">{{ $column['name'] }}</h2>
                    <div class="flex items-center gap-1.5">
                        <span class="count-badge">{{ count($column['tasks']) }}</span>
                        <button
                            type="button"
                            class="btn btn-icon"
                            aria-label="Kelola kolom {{ $column['name'] }}"
                            onclick="document.getElementById('board-status').showModal()"
                        >⋯</button>
                    </div>
                </div>

                <div class="flex flex-1 flex-col gap-2 p-2.5">
                    @foreach ($column['tasks'] as $task)
                        @include('prototype._card', ['task' => $task])
                    @endforeach

                    <form
                        x-data
                        @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: task belum disimpan.' }); $el.reset()"
                        class="mt-1 flex items-stretch gap-1"
                    >
                        <label for="quick-task-{{ $loop->index }}" class="sr-only">Tambah task cepat di {{ $column['name'] }}</label>
                        <input
                            id="quick-task-{{ $loop->index }}"
                            type="text"
                            maxlength="120"
                            required
                            placeholder="Tambah task cepat"
                            class="field field-compact min-w-0 flex-1"
                        >
                        <button type="submit" class="btn field-compact shrink-0" aria-label="Simpan task cepat">+</button>
                    </form>

                    <a href="{{ route('prototype.task.create') }}" class="text-[11px] text-muted transition-colors hover:text-ink">Form lengkap →</a>
                </div>
            </section>
        @endforeach
    </div>

    <p class="mt-3 font-mono text-[10px] uppercase tracking-[0.12em] text-muted">
        Drag antar kolom belum aktif di prototipe; card hanya bisa dibuka.
    </p>

    @include('prototype._dialog-board', ['board' => $board])
    @include('prototype._dialog-status', ['statuses' => $board['statuses']])
    @include('prototype._dialog-tag', ['tags' => $board['tags']])
    @include('prototype._toast')
@endsection