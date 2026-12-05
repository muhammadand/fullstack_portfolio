<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Klik tombol WhatsApp ke nomor Scalify: halaman mana yang menghasilkan calon klien. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wa_clicks', function (Blueprint $table) {
            $table->id();
            $table->string('page_path', 255)->index();
            $table->string('page_title', 200)->nullable();
            $table->string('page_type', 30)->nullable()->index();  // beranda | blog | jasa | layanan | lainnya
            $table->string('placement', 50)->nullable();          // data-wa-placement: hero, blog-cta, floating, ...
            $table->string('wa_number', 20)->nullable();
            $table->string('referrer_host', 100)->nullable();
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 150)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_clicks');
    }
};
