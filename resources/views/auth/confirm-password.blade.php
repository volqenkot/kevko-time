@extends('layouts.guest')

@section('title', 'Passwort bestätigen — '.config('app.name'))
@section('heading', 'Passwort bestätigen')

@section('content')
    <form method="POST" action="{{ url('/user/confirm-password') }}" class="space-y-4">
        @csrf
        <p class="text-sm text-slate-400">Bitte geben Sie Ihr Passwort ein, um fortzufahren (z.&nbsp;B. für 2FA oder sensible Aktionen).</p>
        <div>
            <label for="password" class="mb-1 block text-xs font-medium text-slate-400">Passwort</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <button type="submit" class="w-full rounded-lg bg-slate-100 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
            Bestätigen
        </button>
    </form>
@endsection
