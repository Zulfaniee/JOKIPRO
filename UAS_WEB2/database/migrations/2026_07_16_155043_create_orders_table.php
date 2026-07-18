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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('joki_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('from_rank_id')->constrained('ranks')->onDelete('cascade');
            $table->foreignId('to_rank_id')->constrained('ranks')->onDelete('cascade');
            $table->integer('from_star')->default(0); // bintang awal
            $table->integer('to_star')->default(0);   // bintang tujuan
            $table->bigInteger('total_price');         // total harga (IDR)
            $table->enum('status', ['pending', 'paid', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->string('game_username');           // username akun ML
            $table->string('game_password');           // password akun ML (encrypted)
            $table->string('game_server')->nullable(); // server ML (misal: 5693-1234)
            $table->text('note')->nullable();          // catatan dari customer
            $table->text('joki_note')->nullable();     // catatan dari joki
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
