<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-slate-800 bg-slate-900/90">
        <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-2 px-3 py-2 sm:gap-3 sm:px-4 sm:py-3">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">TimeFlow</p>
                <p class="text-sm font-medium text-slate-200">@yield('header-title', 'Portal')</p>
            </div>
            <nav class="flex flex-wrap items-center justify-end gap-1 text-base sm:gap-2">
                <a href="{{ route('portal.dashboard') }}" class="touch-manipulation inline-flex min-h-11 min-w-[44px] items-center justify-center rounded-lg px-3 text-slate-400 hover:bg-slate-800/80 hover:text-white">Dashboard</a>
                <a href="{{ route('portal.profile') }}" class="touch-manipulation inline-flex min-h-11 min-w-[44px] items-center justify-center rounded-lg px-3 text-slate-400 hover:bg-slate-800/80 hover:text-white">Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="touch-manipulation inline-flex min-h-11 min-w-[44px] items-center justify-center rounded-lg px-3 text-slate-500 hover:bg-slate-800/80 hover:text-red-300">Logout</button>
                </form>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-4xl px-3 py-4 sm:px-4 sm:py-8">
        @yield('content')
    </main>
</body>
</html>
