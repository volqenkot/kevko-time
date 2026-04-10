@extends('layouts.portal')

@section('title', 'Dashboard — '.config('app.name'))
@section('header-title', 'Mitarbeiterportal')

@section('content')
    @php
        $clockBtnGreen = 'flex h-24 min-h-[96px] w-full touch-manipulation items-center justify-center rounded-xl border border-emerald-600/80 bg-emerald-600 px-4 text-center text-2xl font-bold leading-tight text-white shadow-lg transition-transform active:scale-95 sm:text-3xl hover:bg-emerald-500';
        $pausePrimaryBtn = 'flex h-24 min-h-[96px] w-full touch-manipulation items-center justify-center rounded-xl border-2 border-amber-500/90 bg-amber-600 px-4 text-center text-2xl font-bold leading-tight text-white shadow-lg shadow-amber-950/40 transition-transform active:scale-95 sm:text-3xl hover:bg-amber-500';
        $feierabendBtn = 'touch-manipulation flex min-h-14 w-full items-center justify-center rounded-xl border-2 border-red-800/90 bg-red-950/90 px-4 py-4 text-lg font-bold text-red-100 shadow-md shadow-red-950/50 transition-transform active:scale-95 hover:bg-red-900/90 sm:text-xl';
        $statusWork = 'text-emerald-300';
        $statusPause = 'text-amber-400';
        $statusOut = 'text-slate-400';
    @endphp

    <div class="flex flex-col gap-6 sm:gap-8">
        @if ($errors->any())
            <div class="rounded-lg border border-red-900/50 bg-red-950/40 px-4 py-3 text-sm text-red-200">
                {{ $errors->first() }}
            </div>
        @endif
        @if (session('leave_ok'))
            <div class="rounded-lg border border-slate-700 bg-slate-900/80 px-4 py-3 text-sm text-slate-200">
                Urlaubsantrag wurde übermittelt.
            </div>
        @endif

        {{-- Terminal-Zone: möglichst ohne Scroll auf dem Phone bedienbar --}}
        <div class="flex min-h-[calc(100dvh-11rem)] flex-col justify-between gap-6 sm:min-h-0 md:justify-start">
            <div class="text-center">
                <p class="font-mono text-3xl font-semibold tabular-nums tracking-tight text-slate-50 sm:text-4xl">
                    {{ now()->format('H:i') }}
                </p>
                <p class="mt-1 text-sm text-slate-500">{{ now()->translatedFormat('l, d. F Y') }}</p>
                <p class="mt-2 text-sm text-slate-500">{{ $employee->user->name }}</p>
            </div>

            <div class="mx-auto w-full max-w-md rounded-xl border border-slate-700/80 bg-slate-900/60 p-5 shadow-inner sm:p-6">
                <p class="text-center text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Dein Status</p>

                @if ($state === 'clocked_out')
                    <div class="mt-4 flex flex-col items-center gap-3">
                        <div class="flex items-center gap-3">
                            <span class="h-3 w-3 shrink-0 rounded-full bg-slate-500 ring-2 ring-slate-600" aria-hidden="true"></span>
                            <p class="text-center text-xl font-extrabold uppercase leading-tight {{ $statusOut }} sm:text-2xl">
                                Nicht eingestochen
                            </p>
                        </div>
                        <form method="POST" action="{{ route('portal.clock-in') }}" class="mt-2 w-full">
                            @csrf
                            <button type="submit" class="{{ $clockBtnGreen }}">
                                Dienst starten
                            </button>
                        </form>
                    </div>
                @elseif ($state === 'clocked_in')
                    <div class="mt-4 flex flex-col items-center gap-3">
                        <div class="flex items-center gap-3">
                            <span class="relative flex h-4 w-4 shrink-0">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                                <span class="relative inline-flex h-4 w-4 rounded-full bg-emerald-400 ring-2 ring-emerald-500/50" aria-hidden="true"></span>
                            </span>
                            <p class="text-center text-xl font-extrabold uppercase leading-tight {{ $statusWork }} sm:text-2xl">
                                Im Dienst
                            </p>
                        </div>
                        <form method="POST" action="{{ route('portal.pause-start') }}" class="mt-4 w-full">
                            @csrf
                            <button type="submit" class="{{ $pausePrimaryBtn }}">
                                Pause starten
                            </button>
                        </form>

                        <div class="mt-10 w-full border-t border-slate-600/50 pt-10" role="separator" aria-orientation="horizontal">
                            <p class="mb-4 text-center text-[11px] font-medium uppercase tracking-wider text-slate-500">
                                Nur bei Feierabend — nicht mit Pause verwechseln
                            </p>
                            <form method="POST" action="{{ route('portal.clock-out') }}" class="w-full">
                                @csrf
                                <button type="submit" class="{{ $feierabendBtn }}">
                                    Feierabend machen
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-4 flex flex-col items-center gap-3">
                        <div class="flex items-center gap-3">
                            <span class="h-3 w-3 shrink-0 rounded-full bg-amber-400 ring-2 ring-amber-500/50" aria-hidden="true"></span>
                            <p class="text-center text-xl font-extrabold uppercase leading-tight {{ $statusPause }} sm:text-2xl">
                                In der Pause
                            </p>
                        </div>
                        @if ($pause_started_at)
                            <p class="font-mono text-lg tabular-nums text-amber-200/90" id="pause-live">Pause: …</p>
                        @endif
                        <form method="POST" action="{{ route('portal.pause-end') }}" class="mt-4 w-full">
                            @csrf
                            <button type="submit" class="{{ $clockBtnGreen }}">
                                Pause beenden
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- Details: unterhalb der Terminal-Zone --}}
        <div class="space-y-6 border-t border-slate-800 pt-8">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Ist (Netto)</p>
                    <p class="mt-1 text-xl font-semibold tabular-nums text-slate-100">{{ number_format($month_hours, 1, ',', '.') }} h</p>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Plan (Schichten)</p>
                    <p class="mt-1 text-xl font-semibold tabular-nums text-slate-100">{{ number_format($planned_hours, 1, ',', '.') }} h</p>
                </div>
                <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Differenz</p>
                    <p class="mt-1 text-xl font-semibold tabular-nums {{ $variance_hours >= 0 ? 'text-emerald-400' : 'text-amber-400' }}">
                        {{ $variance_hours >= 0 ? '+' : '' }}{{ number_format($variance_hours, 1, ',', '.') }} h
                    </p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Urlaub</p>
                <p class="mt-2 text-sm text-slate-300">
                    Verbleibend: <strong class="text-slate-100">{{ number_format($vacation_remaining, 1, ',', '.') }} Tage</strong>
                    · Anspruch {{ number_format($vacation_entitlement, 1, ',', '.') }} Tage
                    · Ausstehend: {{ $pending_leave_count }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                <h3 class="text-sm font-semibold text-slate-300">Urlaub beantragen</h3>
                <form method="POST" action="{{ route('portal.leave-request') }}" class="mt-3 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="start_date" class="mb-1 block text-xs text-slate-500">Von</label>
                        <input type="date" name="start_date" id="start_date" required value="{{ now()->format('Y-m-d') }}"
                            class="min-h-12 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-base text-slate-100" />
                    </div>
                    <div>
                        <label for="end_date" class="mb-1 block text-xs text-slate-500">Bis</label>
                        <input type="date" name="end_date" id="end_date" required value="{{ now()->format('Y-m-d') }}"
                            class="min-h-12 w-full rounded-lg border border-slate-700 bg-slate-950 px-3 py-2 text-base text-slate-100" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="touch-manipulation min-h-12 rounded-lg bg-slate-700 px-4 py-3 text-base font-semibold text-white transition-transform active:scale-95 hover:bg-slate-600">
                            Antrag senden
                        </button>
                    </div>
                </form>
            </div>

            @if (count($requests))
                <div class="rounded-xl border border-slate-800 bg-slate-900/40 p-4">
                    <h3 class="text-sm font-semibold text-slate-300">Meine Anträge</h3>
                    <table class="mt-3 w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-800 text-left text-xs text-slate-500">
                                <th class="pb-2">Zeitraum</th>
                                <th class="pb-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $req)
                                <tr class="border-b border-slate-800/80">
                                    <td class="py-2 text-slate-300">{{ $req['start'] }} – {{ $req['end'] }}</td>
                                    <td class="py-2 text-slate-400">{{ $req['status_label'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @if ($state === 'pause' && $pause_started_at)
        <script>
            (function () {
                var start = new Date(@json($pause_started_at->toIso8601String()));
                var baseMin = {{ (int) $accumulated_pause_minutes }};
                var el = document.getElementById('pause-live');
                function pad(n) { return n < 10 ? '0' + n : '' + n; }
                function tick() {
                    if (!el) return;
                    var extraSec = Math.floor((Date.now() - start.getTime()) / 1000);
                    var totalSec = baseMin * 60 + extraSec;
                    var m = Math.floor(totalSec / 60);
                    var s = totalSec % 60;
                    el.textContent = 'Pause: ' + m + ':' + pad(s);
                }
                tick();
                setInterval(tick, 1000);
            })();
        </script>
    @endif
@endsection
