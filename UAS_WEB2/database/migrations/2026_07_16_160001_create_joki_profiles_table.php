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
        Schema::create('joki_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->text('bio')->nullable();                        // deskripsi diri joki
            $table->string('mlbb_username')->nullable();            // username ML joki
            $table->integer('win_rate')->default(0);                // win rate (0-100)
            $table->string('highest_rank')->nullable();             // rank tertinggi joki
            $table->integer('total_completed')->default(0);         // total order selesai
            $table->boolean('is_available')->default(true);         // status ketersediaan
            $table->string('profile_photo')->nullable();            // foto profil joki
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('joki_profiles');
    }
};
