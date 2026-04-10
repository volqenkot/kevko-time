<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #111; }
        .header {
            background: #0f172a;
            color: #ecfeff;
            padding: 14px 16px;
            margin: -8mm -8mm 12px -8mm;
        }
        .header h1 { margin: 0; font-size: 16pt; letter-spacing: 0.06em; }
        .header .sub { margin: 4px 0 0; font-size: 9pt; color: #a5f3fc; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 5px; text-align: left; }
        th { background: #f1f5f9; font-size: 8.5pt; }
        td { font-size: 8.5pt; }
        .num { text-align: right; }
        .summary { margin-top: 14px; font-size: 9pt; line-height: 1.5; }
        .summary strong { color: #0e7490; }
        .muted { color: #64748b; font-size: 8pt; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TimeFlow — Lohnabrechnung</h1>
        <div class="sub">{{ $summary['employee'] }} · {{ $summary['period'] }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Datum</th>
                <th>Typ</th>
                <th>Kommen</th>
                <th>Gehen</th>
                <th class="num">Pause (min)</th>
                <th class="num">Netto (Std)</th>
                <th class="num">Stundensatz</th>
                <th class="num">Verdienst (€)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['type'] }}</td>
                    <td>{{ $row['kommen'] }}</td>
                    <td>{{ $row['gehen'] }}</td>
                    <td class="num">{{ $row['pause_min'] }}</td>
                    <td class="num">{{ $row['net_hours'] !== null ? number_format($row['net_hours'], 2, ',', '.') : '—' }}</td>
                    <td class="num">{{ number_format($row['hourly_rate'], 2, ',', '.') }}</td>
                    <td class="num">{{ $row['earnings'] !== null ? number_format($row['earnings'], 2, ',', '.') : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Keine abgeschlossenen Zeiteinträge in diesem Monat.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <strong>Soll / Ist</strong><br>
        Soll-Stunden (Profil): {{ $summary['target_hours_month'] !== null ? number_format($summary['target_hours_month'], 2, ',', '.') : '—' }} h<br>
        Soll anteilig (ohne Feiertage auf Werktage): {{ $summary['effective_target_hours'] !== null ? number_format($summary['effective_target_hours'], 2, ',', '.') : '—' }} h<br>
        Ist-Stunden (Netto, nur Arbeit): <strong>{{ number_format($summary['total_net_hours'], 2, ',', '.') }}</strong> h<br>
        Verdienst (Arbeit): <strong>{{ number_format($summary['total_earnings'], 2, ',', '.') }} €</strong><br>
        <br>
        <strong>Abwesenheiten & Feiertage</strong><br>
        Werktage im Monat: {{ $summary['business_weekdays'] }} · Netto-Werktage (ohne Feiertage): {{ $summary['net_working_weekdays'] }} · Feiertage (Werktage): {{ $summary['holiday_weekdays'] }}<br>
        Log-Zeilen Krank: {{ $summary['sick_log_days'] }} · Log-Zeilen Urlaub: {{ $summary['vacation_log_days'] }}
    </div>

    <p class="muted">Hinweis: Netto-Arbeitszeit und Verdienst beziehen sich auf Einträge vom Typ „Arbeit“. Krank/Urlaub erscheinen zur Transparenz in der Liste.</p>
</body>
</html>
