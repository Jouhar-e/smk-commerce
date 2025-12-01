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
            $table->id('idorder');
            $table->foreignId('iduser')->constrained('users', 'iduser'); // atau 'id' kalau kamu pakai default
            $table->dateTime('order_date');
            $table->float('total');
            $table->float('pay')->nullable();
            $table->float('change')->nullable();

            $table->enum('status', [
                'pending',
                'waiting_payment',
                'processing',
                'completed',
                'canceled'
            ])->default('pending');

            $table->enum('payment_status', [
                'unpaid',
                'waiting_confirmation',
                'paid',
                'rejected'
            ])->default('unpaid');

            $table->string('payment_method')->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->dateTime('payment_confirmed_at')->nullable();
            $table->foreignId('payment_confirmed_by')->nullable()
                ->constrained('users', 'iduser');

            // snapshot data customer
            $table->string('customer_name');
            $table->string('customer_address');
            $table->string('customer_phone');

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
