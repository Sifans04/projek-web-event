<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman pemesanan tiket.
     */
    public function create()
    {
        $events = [
            [
                'name' => 'NCT DREAM',
                'date' => '20 Desember 2026',
                'prices' => [
                    'CAT 1' => 350000,
                    'CAT 2' => 250000,
                    'VIP' => 750000,
                ],
            ],
            [
                'name' => 'NCT 127',
                'date' => '25 Desember 2026',
                'prices' => [
                    'CAT 1' => 400000,
                    'CAT 2' => 300000,
                    'VIP' => 800000,
                ],
            ],
            [
                'name' => 'WAYV',
                'date' => '30 Desember 2026',
                'prices' => [
                    'CAT 1' => 300000,
                    'CAT 2' => 200000,
                    'VIP' => 700000,
                ],
            ],
        ];

        return Inertia::render('Orders/Create', [
            'events' => $events,
        ]);
    }

    /**
     * Menyimpan pesanan tiket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'ticket_category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $events = [
            'NCT DREAM' => [
                'date' => '2026-12-20',
                'prices' => [
                    'CAT 1' => 350000,
                    'CAT 2' => 250000,
                    'VIP' => 750000,
                ],
            ],
            'NCT 127' => [
                'date' => '2026-12-25',
                'prices' => [
                    'CAT 1' => 400000,
                    'CAT 2' => 300000,
                    'VIP' => 800000,
                ],
            ],
            'WAYV' => [
                'date' => '2026-12-30',
                'prices' => [
                    'CAT 1' => 300000,
                    'CAT 2' => 200000,
                    'VIP' => 700000,
                ],
            ],
        ];

        $event = $validated['event_name'];
        $category = $validated['ticket_category'];

        if (!isset($events[$event]['prices'][$category])) {
            return back()->withErrors([
                'ticket_category' => 'Kategori tiket tidak tersedia.',
            ]);
        }

        $totalPrice = $events[$event]['prices'][$category]
            * $validated['quantity'];

        $order = Order::create([
            'user_id' => Auth::id(),
            'event_name' => $event,
            'ticket_category' => $category,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'payment_status' => 'pending',

            'event_address' => 'Stadion Gelora Bung Karno (GBK), Kelurahan Gelora, Kecamatan Tanah Abang, Jakarta Pusat, DKI Jakarta',

            'event_date' => $events[$event]['date'],
            'event_start_time' => '19:00',
            'event_end_time' => 'Sampai selesai',
        ]);

        return redirect()->route('payment.show', $order->id);
    }
}
