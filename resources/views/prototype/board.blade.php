@extends('layouts.app')

@section('title', 'Prototipe board · Task Board')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="label">Prototipe board</p>
            <h1 class="mt-1 text-2xl">{{ $board['name'] }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <span class="chip">{{ count($board['columns']) }} kolom</span>
            <span class="chip">{{ collect($board['columns'])->sum(fn ($column) => count($column['tasks'])) }} task</span>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        @foreach ($board['filters'] as $filter)
            <button
                type="button"
                class="btn btn-quiet"
                aria-disabled="true"
                title="Belum aktif di prototipe"
            >{{ $filter }} <span aria-hidden="true">▾</span></button>
        @endforeach

        <span class="mx-1 hidden h-5 w-px bg-line sm:block" aria-hidden="true"></span>

        <button type="button" class="btn btn-quiet" aria-disabled="true" title="Belum aktif di prototipe">Arsip</button>
        <button type="button" class="btn btn-quiet" aria-disabled="true" title="Belum aktif di prototipe">Ekspor CSV</button>

        <a href="{{ route('prototype.task') }}" class="btn btn-primary ml-auto">Tambah task</a>
    </div>
@endsection

@section('content')
    @include('prototype._banner')

    <div class="flex snap-x gap-3 overflow-x-auto pb-2" role="list" aria-label="Kolom board prototipe">
        @foreach ($board['columns'] as $column)
            <section class="flex w-[17rem] shrink-0 snap-start flex-col border border-line bg-surface" role="listitem">
                <div class="flex items-center justify-between gap-2 border-b border-line px-3 py-2.5">
                    <h2 class="font-mono text-[11px] uppercase tracking-[0.12em] text-muted">{{ $column['name'] }}</h2>
                    <div class="flex items-center gap-1.5">
                        <span class="count-badge">{{ count($column['tasks']) }}</span>
                        <button
                            type="button"
                            class="btn btn-icon"
                            aria-label="Menu kolom {{ $column['name'] }}"
                            aria-disabled="true"
                            title="Belum aktif di prototipe"
                        >⋯</button>
                    </div>
                </div>

                <div class="flex flex-1 flex-col gap-2 p-2.5">
                    @foreach ($column['tasks'] as $task)
                        @include('prototype._card', ['task' => $task])
                    @endforeach

                    <button
                        type="button"
                        class="mt-1 border border-dashed border-line px-2.5 py-2 text-left text-xs text-muted transition-colors hover:border-line-strong hover:text-ink"
                        aria-disabled="true"
                        title="Belum aktif di prototipe"
                    >+ Tambah task</button>
                </div>
            </section>
        @endforeach
    </div>

    <p class="mt-3 font-mono text-[10px] uppercase tracking-[0.12em] text-muted">
        Di aplikasi nyata, card bisa di-drag antar kolom dan diurutkan.
    </p>
@endsection
