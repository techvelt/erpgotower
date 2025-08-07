<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('vendors') && Schema::hasTable('purchases')) {
            // Get all vendors with their user_id
            $vendors = DB::table('vendors')->select('id', 'user_id')->get();
            
            // Update purchases table for each vendor
            foreach ($vendors as $vendor) {
                DB::table('purchases')
                    ->where('user_id', $vendor->user_id)
                    ->update(['vender_id' => $vendor->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse this data migration
    }
};
