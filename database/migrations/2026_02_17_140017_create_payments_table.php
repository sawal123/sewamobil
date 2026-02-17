<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();

            $table->string('payment_code')->unique();

            $table->enum('payment_method', [
                'transfer',
                'midtrans',
                'xendit',
                'cash'
            ]);
            // Siapa yang verifikasi (admin)
            $table->foreignId('verified_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('transaction_id')->nullable();

            $table->decimal('amount', 12, 2);

            $table->string('payment_proof')->nullable();

            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'expired'
            ])->default('pending');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
