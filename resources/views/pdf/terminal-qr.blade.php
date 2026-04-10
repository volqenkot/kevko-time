<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; color: #0f172a; text-align: center; padding-top: 24px; }
        h1 { font-size: 18pt; margin: 0 0 8px; color: #334155; letter-spacing: 0.04em; }
        .sub { color: #64748b; font-size: 10pt; margin-bottom: 28px; }
        .qr-wrap { margin: 0 auto 20px; }
        .url { font-size: 9pt; color: #334155; word-break: break-all; margin-top: 16px; }
        .hint { font-size: 9pt; color: #64748b; margin-top: 24px; max-width: 420px; margin-left: auto; margin-right: auto; line-height: 1.45; }
    </style>
</head>
<body>
    <h1>TimeFlow — Anmeldung</h1>
    <p class="sub">Login-QR für {{ $employee->user->name }}</p>
    <div class="qr-wrap">{!! $qrSvg !!}</div>
    <p class="url">{{ $loginUrl }}</p>
    <p class="hint">QR-Code scannen oder URL öffnen. Anmeldung mit geschäftlicher E-Mail und Passwort (wie im Mitarbeiterportal).</p>
</body>
</html>
