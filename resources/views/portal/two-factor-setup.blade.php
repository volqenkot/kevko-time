@extends('layouts.portal-simple')

@section('title', '2FA einrichten — '.config('app.name'))
@section('header-title', 'Sicherheit einrichten')

@section('content')
    <div class="mx-auto max-w-lg space-y-8">
        <p class="text-center text-sm text-slate-400">
            Ohne bestätigte Zwei-Faktor-Authentifizierung kein Zugang zum Portal — nur dieser Ablauf, keine Ablenkung.
        </p>

        @if (session('status') === 'two-factor-authentication-enabled')
            <div class="rounded-lg border border-emerald-900/50 bg-emerald-950/40 px-4 py-3 text-center text-sm text-emerald-100">
                Schritt 2: Scannen Sie den QR-Code und sichern Sie die Codes unten.
            </div>
        @endif

        {{-- Schritt-für-Schritt-Leiste --}}
        <ol class="flex flex-col gap-3 text-sm sm:flex-row sm:items-stretch sm:justify-between sm:gap-2">
            <li class="flex flex-1 items-center gap-3 rounded-lg border border-slate-800 bg-slate-900/60 px-3 py-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-800 text-sm font-bold text-white">1</span>
                <div>
                    <p class="font-semibold text-slate-100">App laden</p>
                    <p class="text-xs text-slate-500">Google Authenticator, Microsoft Authenticator …</p>
                </div>
            </li>
            <li class="flex flex-1 items-center gap-3 rounded-lg border border-slate-800 bg-slate-900/60 px-3 py-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-800 text-sm font-bold text-white">2</span>
                <div>
                    <p class="font-semibold text-slate-100">QR scannen</p>
                    <p class="text-xs text-slate-500">Oder Schlüssel manuell eingeben</p>
                </div>
            </li>
            <li class="flex flex-1 items-center gap-3 rounded-lg border border-slate-800 bg-slate-900/60 px-3 py-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-800 text-sm font-bold text-white">3</span>
                <div>
                    <p class="font-semibold text-slate-100">Code eintippen</p>
                    <p class="text-xs text-slate-500">6 Ziffern aus der App</p>
                </div>
            </li>
        </ol>

        <div class="rounded-lg border border-slate-800 bg-slate-900/50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Vorbereitung</p>
            <p class="mt-2 text-slate-300">
                <a href="{{ route('password.confirm') }}" class="font-medium text-emerald-400/90 underline hover:text-emerald-300">Passwort bestätigen</a>
                <span class="text-slate-500"> — nötig für die nächsten Schritte.</span>
            </p>
        </div>

        @if (! $user->two_factor_secret)
            <div class="rounded-lg border border-slate-800 bg-slate-900/50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Authenticator starten</p>
                <p class="mt-2 text-sm text-slate-400">Erzeugt den QR-Code und die Wiederherstellungscodes für Schritt 2 und 3.</p>
                <form method="POST" action="{{ url('/user/two-factor-authentication') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="touch-manipulation min-h-14 w-full rounded-lg border border-slate-600 bg-slate-800 px-4 py-3 text-base font-semibold text-slate-100 transition-transform active:scale-95 hover:bg-slate-700 sm:w-auto">
                        Authenticator einrichten
                    </button>
                </form>
            </div>
        @endif

        @if ($pendingConfirmation && $qrSvg)
            <div class="space-y-4 rounded-xl border border-slate-800 bg-slate-900/40 p-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-500/90">Schritt 2 — QR-Code</p>
                    <p class="mt-1 text-xs text-slate-500">Kamera der Authenticator-App auf den Code richten.</p>
                </div>
                <div class="mx-auto flex max-w-[260px] justify-center rounded-lg bg-white p-3 shadow-inner [&_svg]:h-auto [&_svg]:w-full">
                    {!! $qrSvg !!}
                </div>

                @if ($secretPlain)
                    <p class="text-center font-mono text-xs tracking-wider text-slate-400">
                        Manuell: <span class="select-all text-slate-200">{{ $secretPlain }}</span>
                    </p>
                @endif

                @if (count($recoveryCodes))
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Wiederherstellungscodes</p>
                        <p class="mt-1 text-xs text-amber-200/80">Sicher aufbewahren — nur einmal sichtbar.</p>
                        <ul class="mt-3 grid grid-cols-1 gap-1.5 rounded-lg border border-slate-700/80 bg-slate-950/80 p-4 font-mono text-sm text-slate-200 sm:grid-cols-2">
                            @foreach ($recoveryCodes as $code)
                                <li class="select-all tabular-nums">{{ $code }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="border-t border-slate-800 pt-4">
                    <button type="button" id="two-factor-ack"
                        class="touch-manipulation min-h-14 w-full rounded-lg border border-emerald-700/50 bg-emerald-600 px-4 py-3 text-base font-semibold text-white transition-transform active:scale-95 hover:bg-emerald-500">
                        Ich habe den Code gescannt &amp; die Wiederherstellungscodes gespeichert
                    </button>
                </div>

                <div id="two-factor-confirm-section" class="hidden space-y-3 border-t border-slate-800 pt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-500/90">Schritt 3 — Code bestätigen</p>
                    <p class="text-sm text-slate-400">6-stelligen Code aus der App eingeben. Danach öffnet sich das Portal.</p>

                    @if ($errors->getBag('confirmTwoFactorAuthentication')->isNotEmpty())
                        <div class="rounded-lg border border-red-900/50 bg-red-950/40 px-3 py-2 text-xs text-red-200">
                            @foreach ($errors->getBag('confirmTwoFactorAuthentication')->all() as $err)
                                <p>{{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="code" class="mb-1 block text-xs text-slate-500">Einmalcode</label>
                            <input type="text" name="code" id="code" inputmode="numeric" pattern="[0-9]*" maxlength="6" autocomplete="one-time-code" required
                                class="min-h-12 w-full max-w-xs rounded-lg border border-slate-700 bg-slate-950 px-3 py-3 font-mono text-base tracking-[0.35em] text-slate-100 sm:text-lg sm:tracking-[0.4em]" />
                        </div>
                        <button type="submit" class="touch-manipulation min-h-14 w-full rounded-lg border border-emerald-700/50 bg-emerald-600 px-4 py-3 text-base font-bold text-white transition-transform active:scale-95 hover:bg-emerald-500">
                            Code bestätigen &amp; Portal öffnen
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    @if ($pendingConfirmation && $qrSvg)
        <script>
            document.getElementById('two-factor-ack')?.addEventListener('click', function () {
                document.getElementById('two-factor-confirm-section')?.classList.remove('hidden');
                this.setAttribute('disabled', 'disabled');
                this.classList.add('opacity-60', 'cursor-not-allowed');
                document.getElementById('code')?.focus();
            });
        </script>
    @endif
@endsection
