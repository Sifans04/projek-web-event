<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminAttendanceController extends Controller
{
    // HALAMAN SCANNER ADMIN
    public function scanner(): Response
    {
        return Inertia::render('AdminScanner');
    }

    // PROSES SCAN QR INDIVIDUAL
    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'size:64'],
        ]);

        $result = DB::transaction(function () use ($validated) {
            $ticket = Ticket::where('qr_token', $validated['qr_token'])
                ->lockForUpdate()
                ->first();

            if (!$ticket) {
                return [
                    'success' => false,
                    'status' => 'invalid',
                    'message' => 'QR Code tidak valid atau tidak terdaftar.',
                ];
            }

            $order = Order::whereKey($ticket->order_id)
                ->lockForUpdate()
                ->first();

            if (!$order || $order->payment_status !== 'approved') {
                return [
                    'success' => false,
                    'status' => 'not_approved',
                    'message' => 'Pembayaran tiket belum disetujui.',
                ];
            }

            // Muat ulang tiket agar status kehadiran terbaru digunakan.
            $ticket->refresh();

            if ($ticket->checked_out_at !== null) {
                return [
                    'success' => false,
                    'status' => 'already_checked_out',
                    'message' => 'Tiket ini sudah check-out. Scan ditolak.',
                    'ticket_code' => $ticket->ticket_code,
                ];
            }

            // Scan pertama: CHECK-IN
            if ($ticket->checked_in_at === null) {
                $ticket->update([
                    'checked_in_at' => now(),
                ]);

                return [
                    'success' => true,
                    'status' => 'checked_in',
                    'message' => 'CHECK-IN BERHASIL! Pengunjung tercatat masuk.',
                    'ticket_code' => $ticket->ticket_code,
                    'event_name' => $order->event_name,
                    'buyer_name' => $order->user?->name ?? '-',
                    'category' => $order->ticket_category,
                    'time' => now()->format('d-m-Y H:i:s'),
                ];
            }

            // Scan kedua: CHECK-OUT
            $ticket->update([
                'checked_out_at' => now(),
            ]);

            return [
                'success' => true,
                'status' => 'checked_out',
                'message' => 'CHECK-OUT BERHASIL! Pengunjung tercatat keluar.',
                'ticket_code' => $ticket->ticket_code,
                'event_name' => $order->event_name,
                'buyer_name' => $order->user?->name ?? '-',
                'category' => $order->ticket_category,
                'time' => now()->format('d-m-Y H:i:s'),
            ];
        });

        return response()->json($result);
    }

    // CHECK-IN LAMA BERDASARKAN PESANAN
    public function checkIn(Order $order): RedirectResponse
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== 'approved') {
                return 'not_approved';
            }

            if ($lockedOrder->checked_in_at !== null) {
                return 'already_checked_in';
            }

            $lockedOrder->update([
                'checked_in_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'not_approved') {
            return back()->with(
                'error',
                'Tiket belum disetujui. Pengunjung belum bisa check-in.'
            );
        }

        if ($result === 'already_checked_in') {
            return back()->with(
                'error',
                'Tiket ini sudah pernah check-in.'
            );
        }

        return back()->with(
            'success',
            'Check-in berhasil. Waktu kehadiran sudah dicatat.'
        );
    }

    // CHECK-OUT LAMA BERDASARKAN PESANAN
    public function checkOut(Order $order): RedirectResponse
    {
        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== 'approved') {
                return 'not_approved';
            }

            if ($lockedOrder->checked_in_at === null) {
                return 'not_checked_in';
            }

            if ($lockedOrder->checked_out_at !== null) {
                return 'already_checked_out';
            }

            $lockedOrder->update([
                'checked_out_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'not_approved') {
            return back()->with('error', 'Tiket belum disetujui.');
        }

        if ($result === 'not_checked_in') {
            return back()->with(
                'error',
                'Pengunjung harus check-in terlebih dahulu.'
            );
        }

        if ($result === 'already_checked_out') {
            return back()->with(
                'error',
                'Tiket ini sudah pernah check-out.'
            );
        }

        return back()->with(
            'success',
            'Check-out berhasil. Waktu keluar sudah dicatat.'
        );
    }
}
