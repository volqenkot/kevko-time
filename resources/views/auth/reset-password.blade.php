@extends('layouts.guest')

@section('title', 'Neues Passwort — '.config('app.name'))
@section('heading', 'Neues Passwort setzen')

@section('content')
    <form method="POST" action="{{ url('/reset-password') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label for="email" class="mb-1 block text-xs font-medium text-slate-400">E-Mail</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <div>
            <label for="password" class="mb-1 block text-xs font-medium text-slate-400">Neues Passwort</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-xs font-medium text-slate-400">Passwort bestätigen</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <button type="submit" class="w-full rounded-lg bg-slate-100 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
            Passwort speichern
        </button>
    </form>
@endsection
