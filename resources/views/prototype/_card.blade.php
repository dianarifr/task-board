@php
    $progress = $task['progress'];
    $percent = $progress['total'] > 0 ? (int) round($progress['done'] / $progress['total'] * 100) : 0;
@endphp

<article class="border border-line bg-paper px-3 py-3">
    <div class="flex items-start justify-between gap-2">
        <h3 class="font-sans text-sm font-medium leading-snug">
            <a href="{{ route('prototype.task') }}" class="transition-colors hover:text-accent">{{ $task['title'] }}</a>
        </h3>
        <button
            type="button"
            class="btn btn-icon shrink-0"
            aria-label="Menu task {{ $task['title'] }}"
            aria-disabled="true"
            title="Belum aktif di prototipe"
        >⋯</button>
    </div>

    @if ($task['tags'] !== [])
        <div class="mt-2 flex flex-wrap gap-1">
            @foreach ($task['tags'] as $tag)
                <span class="tag-chip" data-tag="{{ $tag['color'] }}">{{ $tag['name'] }}</span>
            @endforeach
        </div>
    @endif

    <div class="mt-2.5 flex flex-wrap items-center gap-x-2 gap-y-1">
        @if ($task['due'] !== null)
            <span class="due-chip" data-state="{{ $task['due']['state'] }}">{{ $task['due']['label'] }}</span>
        @endif

        @if ($task['overdue'])
            <span class="font-mono text-[10px] uppercase tracking-[0.1em] text-danger">terlambat</span>
        @endif

        <span class="count-badge">{{ $progress['done'] }}/{{ $progress['total'] }}</span>

        @if ($progress['total'] > 0)
            <span class="progress-track" role="img" aria-label="Progres {{ $progress['done'] }} dari {{ $progress['total'] }}">
                <span class="progress-fill" style="width: {{ $percent }}%"></span>
            </span>
        @endif
    </div>
</article>
