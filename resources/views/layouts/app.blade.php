<!DOCTYPE html>
<html lang="id" data-theme-preference="{{ auth()->user()?->theme?->value ?? 'system' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Task Board')</title>
    <script>
        (function () {
            var root = document.documentElement;
            var preference = root.dataset.themePreference;

            if (preference === 'light' || preference === 'dark') {
                root.dataset.theme = preference;
                return;
            }

            root.dataset.theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="border-b border-line bg-surface lg:sticky lg:top-0 lg:h-screen lg:border-b-0 lg:border-r">
            <div class="flex h-full flex-col">
                <div class="flex items-baseline justify-between gap-3 border-b border-line px-5 py-5">
                    <a href="{{ route('boards.index') }}" class="inline-flex items-baseline gap-2">
                        <span class="font-serif text-xl font-semibold tracking-[-0.015em]">Task Board</span>
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-muted">pribadi</span>
                    </a>
                </div>

                <nav class="max-h-56 flex-1 overflow-y-auto p-3 lg:max-h-none" aria-label="Daftar board">
                    <p class="label px-2 pb-2">Board</p>

                    <ul class="space-y-1">
                        @forelse ($sidebarBoards as $sidebarBoard)
                            @php($isActive = request()->route('board')?->is($sidebarBoard))
                            <li>
                                <a
                                    href="{{ route('boards.show', $sidebarBoard) }}"
                                    @class([
                                        'flex items-center justify-between gap-2 rounded-panel px-2 py-2 text-sm transition-colors',
                                        'bg-surface-alt text-ink' => $isActive,
                                        'text-ink-soft hover:bg-surface-alt hover:text-ink' => ! $isActive,
                                    ])
                                    @if ($isActive) aria-current="page" @endif
                                >
                                    <span class="truncate">{{ $sidebarBoard->name }}</span>
                                    <span class="count-badge">{{ $sidebarBoard->tasks_count }}</span>
                                </a>
                            </li>
                        @empty
                            <li class="px-2 py-1 text-xs text-muted">Belum ada board.</li>
                        @endforelse
                    </ul>
                </nav>

                <div class="border-t border-line p-3">
                    <button
                        type="button"
                        data-theme-toggle
                        data-url="{{ route('theme.update') }}"
                        aria-pressed="false"
                        class="btn btn-quiet w-full justify-start"
                    >
                        <span class="label" data-theme-label>Tema gelap</span>
                    </button>

                    <div class="mt-2 flex items-center gap-2.5 border-t border-line pt-3">
                        @if (auth()->user()->avatar_url)
                            <img
                                src="{{ auth()->user()->avatar_url }}"
                                alt=""
                                referrerpolicy="no-referrer"
                                class="size-8 shrink-0 rounded-full border border-line object-cover"
                            >
                        @else
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-full border border-line bg-surface-alt font-mono text-xs">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-quiet">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <div class="min-w-0">
            <header class="border-b border-line px-5 py-4">
                @yield('header')
            </header>

            <main class="px-5 py-6">
                @if (session('status'))
                    <p class="mb-5 border border-line bg-surface px-4 py-3 text-sm" role="status">
                        {{ session('status') }}
                    </p>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>