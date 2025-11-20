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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // tipe transaksi: pembelian atau penjualan
            $table->enum('tipe', ['pembelian', 'penjualan']);

            // relasi opsional untuk vendor
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();

            // relasi user yang melakukan transaksi
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->date('tanggal');

            // total keseluruhan
            $table->decimal('total_bayar', 12, 2);

            // metode pembayaran
            $table->foreignId('payment_method_id')->constrained()->cascadeOnDelete();

            $table->string('status')->default('selesai'); // selesai / pending

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
