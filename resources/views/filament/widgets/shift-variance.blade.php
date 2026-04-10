<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Plan vs. Ist (Schichten vs. Zeiterfassung) — {{ $period }}</x-slot>
        <x-slot name="description">Geplante Schichten im Monat gegen erfasste Netto-Arbeitszeit (Typ Arbeit)</x-slot>

        <div class="overflow-x-auto" wire:poll.60s>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left dark:border-white/10">
                        <th class="pb-2 pr-4 font-medium text-gray-950 dark:text-white">Name</th>
                        <th class="pb-2 pr-4 font-medium text-gray-600 dark:text-gray-400">Plan (h)</th>
                        <th class="pb-2 pr-4 font-medium text-gray-600 dark:text-gray-400">Ist (h)</th>
                        <th class="pb-2 font-medium text-gray-600 dark:text-gray-400">Δ (h)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr class="border-b border-gray-100 dark:border-white/5">
                            <td class="py-2 pr-4 font-medium text-gray-950 dark:text-white">{{ $row['name'] }}</td>
                            <td class="py-2 pr-4 tabular-nums text-gray-700 dark:text-gray-300">{{ number_format($row['planned_hours'], 2, ',', '.') }}</td>
                            <td class="py-2 pr-4 tabular-nums text-gray-700 dark:text-gray-300">{{ number_format($row['actual_hours'], 2, ',', '.') }}</td>
                            <td class="py-2 tabular-nums {{ $row['diff_hours'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ $row['diff_hours'] >= 0 ? '+' : '' }}{{ number_format($row['diff_hours'], 2, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-gray-500 dark:text-gray-400">Keine Mitarbeitenden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
