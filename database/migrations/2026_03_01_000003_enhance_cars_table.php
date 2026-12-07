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
        Schema::table('cars', function (Blueprint $table) {
            $table->decimal('overtime_rate_per_hour', 12, 2)->default(50000)->after('price_per_day');
            $table->decimal('driver_price_per_day', 12, 2)->default(150000)->after('overtime_rate_per_hour');
            $table->integer('luggage_capacity')->default(2)->after('seat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['overtime_rate_per_hour', 'driver_price_per_day', 'luggage_capacity']);
        });
    }
};
