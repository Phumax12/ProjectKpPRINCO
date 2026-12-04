<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'diambil', 'batal'])->default('menunggu')->index();
            $table->enum('payment_status', ['belum_dibayar', 'menunggu_verifikasi', 'terverifikasi', 'ditolak'])->default('belum_dibayar')->index();
            $table->enum('payment_method', ['bank_transfer', 'qris'])->nullable();
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('additional_fee', 12, 2)->default(0.00);
            $table->decimal('total_price', 12, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->text('cancelled_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

