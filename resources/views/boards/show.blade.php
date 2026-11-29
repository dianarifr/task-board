@extends('layouts.app')

@section('title', $board->name.' · Task Board')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <a href="{{ route('boards.index') }}" class="label transition-colors hover:text-ink">Semua board</a>
            <h1 class="mt-1 text-2xl">{{ $board->name }}</h1>
        </div>
        <p class="chip">{{ $board->statuses->count() }} kolom</p>
    </div>
@endsection

@section('content')
    <div class="flex snap-x gap-3 overflow-x-auto pb-2">
        @foreach ($board->statuses as $status)
            <section class="flex w-[17rem] shrink-0 snap-start flex-col border border-line bg-surface">
                <div class="flex items-center justify-between gap-2 border-b border-line px-3 py-2.5">
                    <h2 class="font-mono text-[11px] uppercase tracking-[0.12em] text-muted">{{ $status->name }}</h2>
                    <span class="count-badge">{{ $status->tasks->count() }}</span>
                </div>

                <div class="flex flex-1 flex-col gap-2 p-2.5">
                    @forelse ($status->tasks as $task)
                        <article class="border border-line bg-paper px-3 py-3">
                            <h3 class="font-sans text-sm font-medium leading-snug">{{ $task->title }}</h3>

                            @if ($task->priority !== null || $task->due_date !== null)
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @if ($task->priority !== null)
                                        <span class="chip">{{ $task->priority->label() }}</span>
                                    @endif
                                    @if ($task->due_date !== null)
                                        <span class="chip">{{ $task->due_date->translatedFormat('j M') }}</span>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @empty
                        <p class="px-1 py-6 text-center text-xs text-muted">Belum ada task</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection