<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\TicketPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;

class TicketController extends Controller
{
    // Pembeli membuka tiket miliknya
    public function open(Order $order): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (
            $order->payment_status !== 'approved' ||
            !$order->ticket_number
        ) {
            return back()->with(
                'error',
                'Tiket belum tersedia. Pembayaran harus disetujui admin.'
            );
        }

        $url = URL::temporarySignedRoute(
            'tickets.public',
            now()->addYear(),
            ['order' => $order->id]
        );

        return redirect()->to($url);
    }

    // Halaman tiket yang dibuka melalui QR Code
    public function show(Order $order)
    {
        abort_unless(
            $order->payment_status === 'approved' &&
            $order->ticket_number,
            403,
            'Tiket belum aktif.'
        );

        $order->load('user');

        $ticketUrl = URL::temporarySignedRoute(
            'tickets.public',
            now()->addYear(),
            ['order' => $order->id]
        );

        $renderer = new ImageRenderer(
            new RendererStyle(280),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        $qrCode = $writer->writeString($ticketUrl);

        $pdfUrl = URL::temporarySignedRoute(
            'tickets.public.pdf',
            now()->addYear(),
            ['order' => $order->id]
        );

        return view('tickets.show', compact(
            'order',
            'qrCode',
            'pdfUrl'
        ));
    }

    // Mengunduh tiket PDF melalui tautan bertanda tangan
    public function downloadPdf(Order $order)
    {
        abort_unless(
            $order->payment_status === 'approved' &&
            $order->ticket_number,
            403,
            'Tiket belum aktif.'
        );

        $pdf = app(TicketPdfService::class)->render($order);

        return $pdf->download(
            'Tiket-EventHub-' . $order->ticket_number . '.pdf'
        );
    }
}