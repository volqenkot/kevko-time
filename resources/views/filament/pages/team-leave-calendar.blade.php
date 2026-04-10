<x-filament-panels::page>
    @php
        $payload = $this->getCalendarPayload();
        $cal = \Carbon\CarbonImmutable::create($this->year, $this->month, 1);
        $prev = $cal->subMonth();
        $next = $cal->addMonth();
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Überschneidungen und Status aller Urlaubs- und Freistellungsanträge im Monat — vor der Genehmigung prüfen.
        </p>
        <div class="flex items-center gap-2">
            <a href="{{ request()->url() }}?year={{ $prev->year }}&month={{ $prev->month }}"
                class="inline-flex rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-white/10 dark:bg-white/5 dark:text-gray-200 dark:hover:bg-white/10">
                ← {{ $prev->translatedFormat('M Y') }}
            </a>
            <span class="text-sm font-semibold text-gray-950 dark:text-white">
                {{ $cal->translatedFormat('F Y') }}
            </span>
            <a href="{{ request()->url() }}?year={{ $next->year }}&month={{ $next->month }}"
                class="inline-flex rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 dark:border-white/10 dark:bg-white/5 dark:text-gray-200 dark:hover:bg-white/10">
                {{ $next->translatedFormat('M Y') }} →
            </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-white/10">
        <table class="w-full min-w-[640px] border-collapse text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50 dark:border-white/10 dark:bg-white/5">
                    @foreach (['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'] as $wd)
                        <th class="px-2 py-2 text-center text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-400">
                            {{ $wd }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($payload['weeks'] as $week)
                    <tr>
                        @foreach ($week as $cell)
                            <td class="align-top border border-gray-100 p-1 dark:border-white/5 {{ $cell['in_month'] ? 'bg-white dark:bg-gray-900/40' : 'bg-gray-50/80 dark:bg-white/[0.02]' }} min-h-[5rem] w-[14.28%]">
                                @if ($cell['day'])
                                    <div class="px-1 pt-1 text-xs font-medium text-gray-950 dark:text-white">{{ $cell['day'] }}.</div>
                                    <div class="space-y-0.5 px-0.5 pb-1">
                                        @foreach ($cell['leaves'] as $leave)
                                            <div class="truncate rounded border px-1 py-0.5 text-[10px] leading-tight {{ $leave['color'] }}" title="{{ $leave['name'] }} — {{ $leave['label'] }}">
                                                {{ $leave['name'] }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-wrap gap-4 text-xs text-gray-500 dark:text-gray-400">
        <span><span class="inline-block h-2 w-2 rounded bg-amber-500/40"></span> Ausstehend</span>
        <span><span class="inline-block h-2 w-2 rounded bg-emerald-500/40"></span> Genehmigt</span>
        <span><span class="inline-block h-2 w-2 rounded bg-slate-500/40"></span> Abgelehnt</span>
    </div>
</x-filament-panels::page>
