<?php

namespace App\Services;

use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Response;

class TerminalQrPdfService
{
    public function downloadPdf(Employee $employee): Response
    {
        $employee->loadMissing('user');

        $loginUrl = url('/login');

        $options = new QROptions([
            'outputType' => QROutputInterface::MARKUP_SVG,
            'scale' => 5,
            'imageTransparent' => false,
        ]);

        $qrSvg = (new QRCode($options))->render($loginUrl);

        $pdf = Pdf::loadView('pdf.terminal-qr', [
            'employee' => $employee,
            'loginUrl' => $loginUrl,
            'qrSvg' => $qrSvg,
        ])->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^a-z0-9_-]+/i', '-', $employee->user->name);

        return $pdf->download("timeflow-login-qr-{$safeName}-{$employee->id}.pdf");
    }
}
