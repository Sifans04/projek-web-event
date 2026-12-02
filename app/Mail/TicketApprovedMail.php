<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\TicketPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class TicketApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build(): self
    {
        // 1. Ambil data pesanan terbaru beserta pembeli.
        $order = Order::with('user')->findOrFail($this->order->id);

        $this->order = $order;

        // 2. Pastikan tiket individual sudah tersedia.
        $ticketPdf = app(TicketPdfService::class);
        $tickets = $ticketPdf->ensureTickets($order);

        // 3. Buat link halaman tiket untuk tombol di email.
        $ticketUrl = URL::temporarySignedRoute(
            'tickets.public',
            now()->addYear(),
            ['order' => $order->id]
        );

        // 4. Render PDF tiket beserta QR Code setiap tiket.
        $pdfContent = $ticketPdf->render($order, $tickets)->output();

        if (
            empty($pdfContent) ||
            !str_starts_with($pdfContent, '%PDF')
        ) {
            throw new \RuntimeException(
                'Gagal membuat file PDF tiket.'
            );
        }

        return $this->subject(
            'Tiket Konser EventHub - ' . $order->event_name
        )
            ->view('emails.ticket-approved')
            ->with([
                'order' => $order,
                'ticketUrl' => $ticketUrl,
                'tickets' => $tickets,
            ])
            ->attachData(
                $pdfContent,
                'Tiket-EventHub-' . $order->ticket_number . '.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );
    }
}
