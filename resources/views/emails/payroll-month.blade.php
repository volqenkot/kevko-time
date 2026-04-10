<x-mail::message>
# Lohnexport TimeFlow

Anbei finden Sie den Monatsexport für **{{ $employeeName }}** ({{ sprintf('%04d-%02d', $year, $month) }}) als PDF und CSV.

Die Daten dienen der Weiterverarbeitung im Lohnbüro.

<x-mail::button :url="config('app.url').'/admin'">
Zum Admin-Panel
</x-mail::button>

Viele Grüße,<br>
{{ config('app.name') }}
</x-mail::message>
