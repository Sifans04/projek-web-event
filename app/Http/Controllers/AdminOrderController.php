<?php

namespace App\Http\Controllers;

use App\Mail\TicketApprovedMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminOrderController extends Controller
{
    /**
     * MENYETUJUI PEMBAYARAN DAN MENGIRIM TIKET
     */
    public function approve(Order $order): RedirectResponse
    {
        $approved = DB::transaction(function () use ($order): bool {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah pesanan diproses dua kali
            if ($lockedOrder->payment_status !== 'pending') {
                return false;
            }

            // Membuat nomor tiket unik 5 digit
            do {
                $ticketNumber = (string) random_int(10000, 99999);
            } while (
                Order::where('ticket_number', $ticketNumber)->exists()
            );

            $lockedOrder->update([
                'payment_status' => 'approved',
                'ticket_number' => $ticketNumber,
            ]);

            return true;
        });

        if (!$approved) {
            return back()->with(
                'error',
                'Pesanan ini sudah diverifikasi sebelumnya.'
            );
        }

        $order->refresh();
        $order->load('user');

        // Memastikan email pembeli tersedia
        if (!$order->user || !$order->user->email) {
            return back()->with(
                'error',
                'Pembayaran berhasil disetujui, tetapi email pembeli tidak ditemukan.'
            );
        }

        // Mengirim email tiket beserta PDF dan QR Code
        try {
            Mail::to($order->user->email)
                ->send(new TicketApprovedMail($order));

        } catch (Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Pembayaran berhasil disetujui, tetapi email tiket gagal dikirim. Silakan gunakan fitur kirim ulang tiket.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil disetujui. Tiket #' .
            $order->ticket_number .
            ' berhasil dikirim ke email ' .
            $order->user->email
        );
    }

    /**
     * MENGIRIM ULANG TIKET KE EMAIL PEMBELI
     */
    public function resendTicket(Order $order): RedirectResponse
    {
        // Hanya pesanan yang sudah disetujui yang boleh dikirim ulang
        if (
            $order->payment_status !== 'approved' ||
            !$order->ticket_number
        ) {
            return back()->with(
                'error',
                'Tiket belum tersedia karena pembayaran belum disetujui.'
            );
        }

        $order->load('user');

        // Memastikan email pembeli tersedia
        if (!$order->user || !$order->user->email) {
            return back()->with(
                'error',
                'Email pembeli tidak ditemukan.'
            );
        }

        // Mengirim ulang tiket tanpa membuat nomor tiket baru
        try {
            Mail::to($order->user->email)
                ->send(new TicketApprovedMail($order));

        } catch (Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Gagal mengirim ulang tiket. Silakan coba lagi.'
            );
        }

        return back()->with(
            'success',
            'Tiket #' .
            $order->ticket_number .
            ' berhasil dikirim ulang ke email ' .
            $order->user->email
        );
    }

    /**
     * MENOLAK PEMBAYARAN
     */
    public function reject(Order $order): RedirectResponse
    {
        if ($order->payment_status !== 'pending') {
            return back()->with(
                'error',
                'Pesanan ini sudah diverifikasi sebelumnya.'
            );
        }

        $order->update([
            'payment_status' => 'rejected',
        ]);

        return back()->with(
            'success',
            'Pembayaran berhasil ditolak. Pembeli dapat mengunggah ulang bukti pembayaran.'
        );
    }
}
