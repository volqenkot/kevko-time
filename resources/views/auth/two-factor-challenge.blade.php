@extends('layouts.guest')

@section('title', '2FA — '.config('app.name'))
@section('heading', 'Bestätigungscode')

@section('content')
    <form method="POST" action="{{ url('/two-factor-challenge') }}" class="space-y-4">
        @csrf
        <p class="text-sm text-slate-400">Geben Sie den Code aus Ihrer Authenticator-App oder einen Wiederherstellungscode ein.</p>
        <div>
            <label for="code" class="mb-1 block text-xs font-medium text-slate-400">Code</label>
            <input id="code" type="text" name="code" inputmode="numeric" autofocus autocomplete="one-time-code"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm tracking-widest text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <div>
            <label for="recovery_code" class="mb-1 block text-xs font-medium text-slate-400">Oder Wiederherstellungscode</label>
            <input id="recovery_code" type="text" name="recovery_code" autocomplete="off"
                class="w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
        </div>
        <button type="submit" class="w-full rounded-lg bg-slate-100 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">
            Fortfahren
        </button>
    </form>
@endsection
