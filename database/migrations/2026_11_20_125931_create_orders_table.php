
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('event_name');
            $table->string('ticket_category');
            $table->integer('quantity');
            $table->decimal('total_price', 12, 2);

            $table->string('payment_proof')->nullable();
            $table->enum('payment_status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->string('ticket_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
