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
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('rental_type', ['self_drive', 'with_driver'])->default('self_drive')->after('car_id');
            $table->foreignId('driver_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->decimal('driver_fee', 12, 2)->default(0)->after('price_per_day');
            $table->dateTime('actual_return_datetime')->nullable()->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->dropColumn(['rental_type', 'driver_id', 'driver_fee', 'actual_return_datetime']);
        });
    }
};
