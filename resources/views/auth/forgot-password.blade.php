@extends('layouts.guest')

@section('title', 'Passwort zurücksetzen — '.config('app.name'))
@section('heading', 'Passwort zurücksetzen')

@section('content')
    <form method="POST" action="{{ url('/forgot-password') }}" class="space-y-4">
        @csrf
        <p class="text-sm text-slate-400">Wir senden Ihnen einen Link zum Zurücksetzen an Ihre E-Mail-Adresse.</p>
        <div>
            <label for="email" class="mb-1 block text-xs font-medium text-slate-400">E-Mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <button type="submit" class="w-full rounded-lg bg-slate-100 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
            Link senden
        </button>
        <a href="{{ route('login') }}" class="block text-center text-xs text-slate-500 hover:text-slate-300">Zur Anmeldung</a>
    </form>
@endsection
