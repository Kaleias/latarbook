<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indexes for the columns most queries filter on.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['room_id', 'start_time', 'end_time']);
            $table->index(['status', 'start_time']);
            $table->index('department');
        });

        Schema::table('booking_requests', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['room_id', 'start_time', 'end_time']);
            $table->dropIndex(['status', 'start_time']);
            $table->dropIndex(['department']);
        });

        Schema::table('booking_requests', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
