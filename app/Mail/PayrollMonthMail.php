<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PayrollMonthMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $employeeName,
        public int $year,
        public int $month,
        public string $pdfContent,
        public string $csvContent,
        public string $pdfFilename,
        public string $csvFilename,
    ) {}

    public function envelope(): Envelope
    {
        $label = sprintf('%04d-%02d', $this->year, $this->month);

        return new Envelope(
            subject: 'TimeFlow Lohnexport '.$this->employeeName.' '.$label,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.payroll-month',
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(fn () => $this->pdfContent, $this->pdfFilename)
                ->withMime('application/pdf'),
            \Illuminate\Mail\Mailables\Attachment::fromData(fn () => $this->csvContent, $this->csvFilename)
                ->withMime('text/csv'),
        ];
    }
}
