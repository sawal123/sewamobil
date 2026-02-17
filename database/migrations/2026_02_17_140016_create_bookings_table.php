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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code')->unique();

            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            /*
    |--------------------------------------------------------------------------
    | Snapshot Customer Data
    |--------------------------------------------------------------------------
    | Disimpan agar data tetap ada walaupun user berubah
    */

            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone');
            $table->string('customer_identity_number')->nullable();
            $table->string('customer_identity_photo')->nullable();
            $table->text('customer_address')->nullable();

            /*
    |--------------------------------------------------------------------------
    | Rental Info
    |--------------------------------------------------------------------------
    */

            $table->date('start_date');
            $table->date('end_date');

            $table->integer('total_days');
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->decimal('deposit_amount', 12, 2)->nullable();
            $table->decimal('late_fee_amount', 12, 2)->nullable();
            $table->decimal('total_amount', 12, 2);

            /*
    |--------------------------------------------------------------------------
    | Status
    |--------------------------------------------------------------------------
    */

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'ongoing',
                'completed',
                'canceled'
            ])->default('pending');

            $table->enum('payment_status', [
                'unpaid',
                'partial',
                'paid',
                'refunded'
            ])->default('unpaid');

            /*
    |--------------------------------------------------------------------------
    | Location
    |--------------------------------------------------------------------------
    */

            $table->string('pickup_location')->nullable();
            $table->string('return_location')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
