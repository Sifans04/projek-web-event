<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan index untuk kolom yang sering dipakai filter/urut/relasi.
     *
     * Sebelumnya orders tidak memiliki index sekunder sama sekali dan
     * tickets.order_id tidak ter-index, sehingga dashboard admin, riwayat
     * pembeli, dan pembuatan tiket melakukan full table scan.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'orders_user_id_created_at_index');
            $table->index(['payment_status', 'created_at'], 'orders_payment_status_created_at_index');
            $table->index(['event_name', 'created_at'], 'orders_event_name_created_at_index');
            $table->unique('ticket_number', 'orders_ticket_number_unique');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->index('order_id', 'tickets_order_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('tickets_order_id_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique('orders_ticket_number_unique');
            $table->dropIndex('orders_event_name_created_at_index');
            $table->dropIndex('orders_payment_status_created_at_index');
            $table->dropIndex('orders_user_id_created_at_index');
        });
    }
};
