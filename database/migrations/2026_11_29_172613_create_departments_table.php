<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the departments table with the four defaults plus any department code already used in the data.
     */
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->timestamps();
        });

        $defaults = ['hr' => 'HR', 'finance' => 'Finance', 'it' => 'IT', 'marketing' => 'Marketing'];

        $codesInUse = collect()
            ->merge(DB::table('users')->whereNotNull('department')->distinct()->pluck('department'))
            ->merge(DB::table('profiles')->whereNotNull('department')->distinct()->pluck('department'))
            ->merge(DB::table('bookings')->whereNotNull('department')->distinct()->pluck('department'))
            ->merge(DB::table('booking_requests')->whereNotNull('department')->distinct()->pluck('department'))
            ->filter()
            ->unique();

        $rows = collect($defaults)
            ->union($codesInUse->mapWithKeys(fn (string $code) => [$code => ucwords(str_replace(['_', '-'], ' ', $code))]))
            ->map(fn (string $name, string $code) => ['code' => $code, 'name' => $name, 'created_at' => now(), 'updated_at' => now()])
            ->values()
            ->all();

        DB::table('departments')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
