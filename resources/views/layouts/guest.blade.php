<!DOCTYPE html>
<html lang="id" data-theme-preference="system">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Task Board')</title>
    <script>
        (function () {
            var root = document.documentElement;

            root.dataset.theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="mx-auto flex min-h-screen w-full max-w-5xl flex-col px-5">
        <header class="flex flex-wrap items-baseline justify-between gap-3 border-b border-line py-6">
            <a href="{{ route('home') }}" class="inline-flex items-baseline gap-2">
                <span class="font-serif text-xl font-semibold tracking-[-0.015em]">Task Board</span>
                <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-muted">pribadi</span>
            </a>
            <span class="label">kanban tanpa ribet</span>
        </header>

        <main class="flex flex-1 items-center justify-center py-16">
            @yield('content')
        </main>

        <footer class="border-t border-line py-6 text-xs text-muted">
            Data hanya bisa diakses oleh akun pemiliknya.
        </footer>
    </div>
</body>
</html>