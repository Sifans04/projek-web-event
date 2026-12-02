<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GenerateExistingTickets extends Command
{
    protected $signature = 'tickets:generate-existing';

    protected $description = 'Membuat tiket individual untuk semua pesanan yang sudah disetujui';

    public function handle(): int
    {
        $orders = Order::where('payment_status', 'approved')
            ->whereNotNull('ticket_number')
            ->orderBy('id')
            ->get();

        if ($orders->isEmpty()) {
            $this->info('Tidak ada pesanan yang perlu diproses.');
            return self::SUCCESS;
        }

        $created = 0;

        foreach ($orders as $order) {
            $numberCreated = DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedOrder) {
                    return 0;
                }

                $existingCount = $lockedOrder->tickets()->count();
                $quantity = (int) $lockedOrder->quantity;

                if ($existingCount >= $quantity) {
                    return 0;
                }

                $numberCreated = 0;

                for ($i = $existingCount + 1; $i <= $quantity; $i++) {
                    Ticket::create([
                        'order_id' => $lockedOrder->id,

                        'ticket_code' => sprintf(
                            'EH-%d-%02d',
                            $lockedOrder->id,
                            $i
                        ),

                        'qr_token' => Str::random(64),

                        // Pertahankan riwayat absensi pesanan lama.
                        'checked_in_at' => $lockedOrder->checked_in_at,
                        'checked_out_at' => $lockedOrder->checked_out_at,
                    ]);

                    $numberCreated++;
                }

                return $numberCreated;
            });

            $created += $numberCreated;

            if ($numberCreated > 0) {
                $this->info(
                    "Pesanan #{$order->id}: {$numberCreated} tiket dibuat."
                );
            }
        }

        $this->info("Selesai! Total tiket baru dibuat: {$created}");

        return self::SUCCESS;
    }
}