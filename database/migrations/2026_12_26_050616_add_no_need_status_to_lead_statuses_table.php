<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('lead_statuses')->where('slug', 'no_need')->exists()) {
            $maxOrder = (int) DB::table('lead_statuses')->max('sort_order');
            DB::table('lead_statuses')->insert([
                'name' => 'No Need',
                'slug' => 'no_need',
                'color' => '#64748b',
                'sort_order' => $maxOrder + 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('lead_statuses')->where('slug', 'no_need')->update([
                'is_active' => true,
                'updated_at' => now(),
            ]);
        }

        Cache::forget('lead_statuses_active');
    }

    public function down(): void
    {
        DB::table('lead_statuses')->where('slug', 'no_need')->delete();
        Cache::forget('lead_statuses_active');
    }
};
