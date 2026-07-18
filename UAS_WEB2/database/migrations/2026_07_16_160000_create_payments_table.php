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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->bigInteger('amount');                          // jumlah pembayaran (IDR)
            $table->enum('method', ['transfer_bank', 'dana', 'ovo', 'gopay', 'qris'])->default('transfer_bank');
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
            $table->string('proof_image')->nullable();             // bukti transfer
            $table->string('bank_name')->nullable();               // nama bank/e-wallet
            $table->string('account_number')->nullable();          // nomor rekening tujuan
            $table->text('rejection_reason')->nullable();          // alasan ditolak
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
