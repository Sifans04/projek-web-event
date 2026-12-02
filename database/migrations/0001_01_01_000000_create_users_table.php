<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Nomor unik untuk setiap tiket
            $table->string('ticket_code')->unique();

            // Token rahasia untuk QR Code
            $table->string('qr_token', 64)->unique();

            // Waktu kehadiran masing-masing tiket
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['order_id']);

            $table->dropUnique(['ticket_code']);
            $table->dropUnique(['qr_token']);

            $table->dropColumn([
                'order_id',
                'ticket_code',
                'qr_token',
                'checked_in_at',
                'checked_out_at',
            ]);
        });
    }
};
