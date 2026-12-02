<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Ticket;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketPdfService
{
    /**
     * Pastikan setiap tiket individual milik pesanan sudah tersedia.
     *
     * @return Collection<int, Ticket>
     */
    public function ensureTickets(Order $order): Collection
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = max(0, (int) $lockedOrder->quantity);

            for ($i = 1; $i <= $quantity; $i++) {
                $ticketCode = sprintf(
                    'EH-%d-%02d',
                    $lockedOrder->id,
                    $i
                );

                Ticket::firstOrCreate(
                    [
                        'ticket_code' => $ticketCode,
                    ],
                    [
                        'order_id' => $lockedOrder->id,
                        'qr_token' => Str::random(64),
                        'checked_in_at' => $lockedOrder->checked_in_at,
                        'checked_out_at' => $lockedOrder->checked_out_at,
                    ]
                );
            }
        });

        $tickets = $order->tickets()
            ->orderBy('ticket_code')
            ->get();

        $order->setRelation('tickets', $tickets);

        return $tickets;
    }

    /**
     * Render tiket PDF beserta QR Code setiap tiket.
     *
     * @param  Collection<int, Ticket>|null  $tickets
     */
    public function render(Order $order, ?Collection $tickets = null): DomPdf
    {
        $order->loadMissing('user');

        $tickets ??= $this->ensureTickets($order);

        $writer = new Writer(
            new ImageRenderer(
                new RendererStyle(280),
                new SvgImageBackEnd()
            )
        );

        $pdfTickets = $tickets
            ->map(fn (Ticket $ticket) => [
                'ticket' => $ticket,
                'qrCode' => $writer->writeString($ticket->qr_token),
                'qrMime' => 'image/svg+xml',
            ])
            ->values();

        return Pdf::loadView('tickets.pdf', [
            'order' => $order,
            'tickets' => $pdfTickets,
        ])->setPaper('a5', 'portrait');
    }
}
