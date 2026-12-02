<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        // ==========================================
        // FILTER
        // ==========================================

        $eventFilter = $request->query('event', 'all');
        $statusFilter = $request->query('status', 'all');

        $validEvents = [
            'NCT DREAM',
            'NCT 127',
            'WAYV',
        ];

        $validStatuses = [
            'pending',
            'approved',
            'rejected',
        ];

        if (!in_array($eventFilter, $validEvents) && $eventFilter !== 'all') {
            $eventFilter = 'all';
        }

        if (!in_array($statusFilter, $validStatuses) && $statusFilter !== 'all') {
            $statusFilter = 'all';
        }

        // ==========================================
        // STATISTIK KESELURUHAN
        // ==========================================

        $approvedOrders = Order::where('payment_status', 'approved');

        $statistics = [
            'total_orders' => Order::count(),

            'tickets_sold' => (clone $approvedOrders)
                ->sum('quantity'),

            'pending_orders' => Order::where('payment_status', 'pending')
                ->count(),

            'visitors_present' => Order::whereNotNull('checked_in_at')
                ->whereNull('checked_out_at')
                ->count(),

            'total_revenue' => (clone $approvedOrders)
                ->sum('total_price'),
        ];

        // ==========================================
        // QUERY LAPORAN BERDASARKAN FILTER EVENT
        // ==========================================

        $reportQuery = Order::query();

        if ($eventFilter !== 'all') {
            $reportQuery->where('event_name', $eventFilter);
        }

        if ($statusFilter !== 'all') {
            $reportQuery->where('payment_status', $statusFilter);
        }

        // ==========================================
        // LAPORAN PENJUALAN PER EVENT
        // Hanya pembayaran approved
        // ==========================================

        $salesByEventQuery = Order::where('payment_status', 'approved');

        if ($eventFilter !== 'all') {
            $salesByEventQuery->where('event_name', $eventFilter);
        }

        $salesByEvent = $salesByEventQuery
            ->selectRaw(
                'event_name, SUM(quantity) as tickets_sold, SUM(total_price) as revenue'
            )
            ->groupBy('event_name')
            ->orderBy('event_name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->event_name,
                    'tickets_sold' => (int) $item->tickets_sold,
                    'revenue' => (float) $item->revenue,
                ];
            })
            ->values();

        // ==========================================
        // LAPORAN PENJUALAN PER KATEGORI
        // Hanya pembayaran approved
        // ==========================================

        $salesByCategoryQuery = Order::where('payment_status', 'approved');

        if ($eventFilter !== 'all') {
            $salesByCategoryQuery->where('event_name', $eventFilter);
        }

        $salesByCategory = $salesByCategoryQuery
            ->selectRaw(
                'ticket_category, SUM(quantity) as tickets_sold, SUM(total_price) as revenue'
            )
            ->groupBy('ticket_category')
            ->orderBy('ticket_category')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->ticket_category,
                    'tickets_sold' => (int) $item->tickets_sold,
                    'revenue' => (float) $item->revenue,
                ];
            })
            ->values();

        // ==========================================
        // DAFTAR PESANAN BERDASARKAN FILTER
        // ==========================================

        $orders = (clone $reportQuery)
            ->with('user')
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'buyer_name' => $order->user?->name ?? 'Pengguna',
                    'buyer_email' => $order->user?->email ?? '-',
                    'event_name' => $order->event_name,
                    'ticket_category' => $order->ticket_category,
                    'quantity' => $order->quantity,
                    'total_price' => $order->total_price,
                    'payment_proof' => $order->payment_proof,
                    'payment_proof_url' => $order->payment_proof
                        ? Storage::disk('public')->url($order->payment_proof)
                        : null,
                    'payment_status' => $order->payment_status,
                    'ticket_number' => $order->ticket_number,
                    'checked_in_at' => $order->checked_in_at,
                    'checked_out_at' => $order->checked_out_at,
                ];
            })
            ->values();

        // ==========================================
        // DAFTAR EVENT
        // ==========================================

        $events = [
            [
                'name' => 'NCT DREAM',
                'date' => '20 Desember 2026',
            ],
            [
                'name' => 'NCT 127',
                'date' => '25 Desember 2026',
            ],
            [
                'name' => 'WAYV',
                'date' => '30 Desember 2026',
            ],
        ];

        // ==========================================
        // KIRIM DATA KE INERTIA
        // ==========================================

        return Inertia::render('AdminDashboard', [
            'statistics' => $statistics,
            'orders' => $orders,
            'events' => $events,
            'salesByEvent' => $salesByEvent,
            'salesByCategory' => $salesByCategory,

            'filters' => [
                'event' => $eventFilter,
                'status' => $statusFilter,
            ],
        ]);
    }
}
