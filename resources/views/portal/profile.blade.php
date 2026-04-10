@extends('layouts.portal')

@section('title', 'Mein Profil — '.config('app.name'))
@section('header-title', 'Mein Profil')

@section('content')
    <div class="mx-auto max-w-md space-y-8">
        @if ($errors->getBag('updatePassword')->isNotEmpty())
            <div class="rounded-lg border border-red-900/50 bg-red-950/40 px-4 py-3 text-sm text-red-200">
                @foreach ($errors->getBag('updatePassword')->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <section class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
            <h2 class="text-sm font-semibold text-slate-200">Passwort ändern</h2>
            <p class="mt-1 text-xs text-slate-500">Über Laravel Fortify (gesicherte Session).</p>
            <form method="POST" action="{{ url('/user/password') }}" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="current_password" class="mb-1 block text-xs text-slate-400">Aktuelles Passwort</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                        class="min-h-12 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-base text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
                </div>
                <div>
                    <label for="password" class="mb-1 block text-xs text-slate-400">Neues Passwort</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="min-h-12 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-base text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-xs text-slate-400">Bestätigen</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="min-h-12 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-base text-slate-100 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500" />
                </div>
                <button type="submit" class="touch-manipulation min-h-12 w-full rounded-lg bg-slate-200 py-3 text-base font-semibold text-slate-900 transition-transform active:scale-95 hover:bg-white">
                    Passwort speichern
                </button>
            </form>
        </section>

        <section class="rounded-xl border border-slate-800 bg-slate-900/60 p-5">
            <h2 class="text-sm font-semibold text-slate-200">Zwei-Faktor-Authentifizierung</h2>
            <p class="mt-2 text-sm text-slate-400">
                @if ($user->hasEnabledTwoFactorAuthentication())
                    <span class="text-emerald-400">Aktiv</span>
                    @if ($user->two_factor_confirmed_at)
                        <span class="text-slate-500">(seit {{ $user->two_factor_confirmed_at->format('d.m.Y H:i') }})</span>
                    @endif
                @else
                    <span class="text-amber-400">Nicht aktiv — im Portal ist 2FA verpflichtend.</span>
                @endif
            </p>
            <p class="mt-3 text-xs text-slate-500">
                <a href="{{ url('/user/confirm-password') }}" class="text-slate-300 underline hover:text-white">Passwort bestätigen</a>,
                dann <a href="{{ url('/user/two-factor-qr-code') }}" class="text-slate-300 underline hover:text-white">QR-Code</a>
                (nach Aktivierung) bzw. Fortify-Dokumentation.
            </p>
            @if ($user->hasEnabledTwoFactorAuthentication())
                <form method="POST" action="{{ url('/user/two-factor-authentication') }}" class="mt-4" onsubmit="return confirm('2FA wirklich deaktivieren? Das Portal ist dann gesperrt, bis 2FA erneut eingerichtet ist.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-400 underline hover:text-red-300">2FA deaktivieren</button>
                </form>
            @endif
        </section>
    </div>
@endsection
