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
    <div class="flex min-h-dvh flex-col items-center justify-center px-4 py-10">
        <div class="mb-8 text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">TimeFlow</p>
            <h1 class="mt-1 text-lg font-semibold text-slate-200">@yield('heading', 'Anmelden')</h1>
        </div>
        <div class="w-full max-w-sm rounded-xl border border-slate-800 bg-slate-900/80 p-6 shadow-xl shadow-slate-950/50 backdrop-blur">
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-900/60 bg-red-950/40 px-3 py-2 text-sm text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </div>
        <p class="mt-8 text-center text-xs text-slate-600">© {{ date('Y') }} {{ config('app.name') }}</p>
    </div>
</body>
</html>
