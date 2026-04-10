<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Soll/Ist — {{ $period }}</x-slot>
        <x-slot name="description">Netto-Arbeitszeit (Typ Arbeit) vs. monatliche Soll-Stunden</x-slot>

        <div class="space-y-4" wire:poll.30s>
            @forelse ($rows as $row)
                @php
                    $tierClasses = match ($row['tier']) {
                        'low' => 'bg-slate-400 dark:bg-slate-500',
                        'mid' => 'bg-cyan-500 dark:bg-cyan-400',
                        'high' => 'bg-orange-500 dark:bg-orange-400',
                        'overtime' => 'animate-pulse bg-orange-600 dark:bg-orange-500',
                        default => 'bg-cyan-500 dark:bg-cyan-400',
                    };
                @endphp
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-950 dark:text-white">{{ $row['name'] }}</span>
                        <span class="text-gray-600 dark:text-gray-400 tabular-nums">
                            {{ number_format($row['net_hours'], 1, ',', '.') }} h
                            / {{ $row['target_hours'] > 0 ? number_format($row['target_hours'], 1, ',', '.') : '—' }} h
                            ({{ $row['percent'] }}%)
                        </span>
                    </div>
                    <div class="h-2.5 w-full rounded-full bg-gray-200 dark:bg-gray-800 overflow-hidden">
                        <div
                            class="h-full rounded-full transition-all {{ $tierClasses }}"
                            style="width: {{ $row['bar_width'] }}%"
                        ></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 dark:text-gray-400">Keine Mitarbeitenden hinterlegt.</p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
