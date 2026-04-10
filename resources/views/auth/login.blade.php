@extends('layouts.guest')

@section('title', 'Anmelden — '.config('app.name'))
@section('heading', 'Anmelden')

@section('content')
    <form method="POST" action="{{ url('/login') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-xs font-medium text-slate-400">E-Mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-600 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <div>
            <label for="password" class="mb-1 block text-xs font-medium text-slate-400">Passwort</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <div class="flex items-center justify-between gap-2">
            <label class="flex items-center gap-2 text-xs text-slate-400">
                <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-950 text-slate-300" />
                Angemeldet bleiben
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-slate-400 underline hover:text-slate-200">Passwort vergessen?</a>
            @endif
        </div>
        <button type="submit" class="w-full rounded-lg bg-slate-100 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
            Anmelden
        </button>
    </form>
@endsection
