@extends('layouts.app')

@section('title', 'Board · Task Board')

@section('header')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="label">Board</p>
            <h1 class="mt-1 text-2xl">Semua board</h1>
        </div>

        <form method="POST" action="{{ route('boards.store') }}" class="flex w-full max-w-sm items-end gap-2">
            @csrf
            <div class="min-w-0 flex-1">
                <label for="name" class="label">Board baru</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="field"
                    placeholder="mis. Proyek situs"
                    value="{{ old('name') }}"
                    maxlength="60"
                    required
                >
            </div>
            <button type="submit" class="btn btn-primary">Buat</button>
        </form>
    </div>

    @error('name')
        <p class="mt-3 text-sm text-danger" role="alert">{{ $message }}</p>
    @enderror
@endsection

@section('content')
    @if ($boards->isEmpty())
        <div class="panel px-6 py-10">
            <h2 class="text-lg">Belum ada board</h2>
            <p class="mt-2 max-w-prose text-sm text-ink-soft">
                Board pertama akan otomatis berisi kolom Pending, Progress, dan Selesai. Kamu bisa mengubah nama kolomnya nanti.
            </p>
        </div>
    @else
        <ul class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($boards as $board)
                <li>
                    <a
                        href="{{ route('boards.show', $board) }}"
                        class="panel block h-full px-4 py-4 transition-colors hover:bg-surface-alt"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-lg leading-snug">{{ $board->name }}</h2>
                            <span class="count-badge shrink-0">{{ $board->tasks_count }} task</span>
                        </div>
                        <p class="mt-3 font-mono text-[10px] uppercase tracking-[0.12em] text-muted">buka board</p>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection