<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminReportController extends Controller
{
    public function export(Request $request)
    {
        $validated = $request->validate([
            'event' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:all,pending,approved,rejected'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $query = Order::with('user');

        if (!empty($validated['event']) && $validated['event'] !== 'all') {
            $query->where('event_name', $validated['event']);
        }

        if (
            !empty($validated['status']) &&
            $validated['status'] !== 'all'
        ) {
            $query->where('payment_status', $validated['status']);
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }

        $fileName = 'laporan-eventhub-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            $formatDate = function ($date) {
                if (!$date) {
                    return '-';
                }

                return Carbon::parse($date)
                    ->timezone(config('app.timezone'))
                    ->format('d/m/Y H:i:s');
            };

            fputcsv($file, [
                'ID Pesanan',
                'Nama Pembeli',
                'Email Pembeli',
                'Nama Event',
                'Kategori Tiket',
                'Jumlah Tiket',
                'Total Pembayaran',
                'Status Pembayaran',
                'Nomor Tiket',
                'Waktu Check-in',
                'Waktu Check-out',
                'Tanggal Pesanan',
            ], ';', '"', '');

            $query->orderBy('id')
                ->chunkById(500, function ($orders) use ($file, $formatDate) {
                    foreach ($orders as $order) {
                        fputcsv($file, [
                            $order->id,
                            $order->user?->name ?? 'Pengguna',
                            $order->user?->email ?? '-',
                            $order->event_name,
                            $order->ticket_category,
                            $order->quantity,
                            $order->total_price,
                            $order->payment_status,
                            $order->ticket_number ?? '-',
                            $formatDate($order->checked_in_at),
                            $formatDate($order->checked_out_at),
                            $formatDate($order->created_at),
                        ], ';', '"', '');
                    }
                });

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }
}
