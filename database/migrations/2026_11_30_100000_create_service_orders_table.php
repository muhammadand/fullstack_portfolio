<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Order jasa (website + automation) dari Scalify Office: DP/lunas lewat QRIS dinamis, dikonfirmasi manual oleh owner.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 40)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('business_name', 150);
            $table->string('customer_name', 100);
            $table->string('phone', 30)->index();
            $table->json('items');
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('total');
            $table->string('payment_type', 10);                       // dp | full
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->string('payment_status', 20)->default('pending')->index(); // pending | dp_paid | paid | failed
            // Tagihan QRIS yang sedang berjalan (DP, lunas, atau pelunasan)
            $table->string('invoice_stage', 20);                      // dp | full | settlement
            $table->unsignedBigInteger('invoice_amount');
            $table->string('invoice_status', 20)->default('pending'); // pending | paid | failed
            $table->text('qris_payload')->nullable();
            $table->string('transaction_id', 100)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('quote')->nullable();
            $table->json('raw_response')->nullable();
            $table->text('notes')->nullable();
            $table->string('source', 30)->default('scalify_office');
            $table->timestamp('dp_paid_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
