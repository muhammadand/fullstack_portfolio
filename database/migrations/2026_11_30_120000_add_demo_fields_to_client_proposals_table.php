<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Data tambahan untuk demo website yang dibuat otomatis oleh Scalify Office (agent WA):
 * jenis usaha, kota, dan data Google Maps (rating, jumlah ulasan, alamat, link) untuk mengisi template umum.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('client_proposals', function (Blueprint $table) {
            if (! Schema::hasColumn('client_proposals', 'business_type')) {
                $table->string('business_type', 120)->nullable()->after('brand_name');
            }
            if (! Schema::hasColumn('client_proposals', 'city')) {
                $table->string('city', 120)->nullable()->after('business_type');
            }
            if (! Schema::hasColumn('client_proposals', 'meta')) {
                $table->json('meta')->nullable()->after('city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_proposals', function (Blueprint $table) {
            foreach (['meta', 'city', 'business_type'] as $col) {
                if (Schema::hasColumn('client_proposals', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
