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
            $table->id('payment_id');
            $table->unsignedBigInteger('res_id');
            $table->decimal('amount', 10, 2);
            $table->string('proof_path')->nullable(); // For Gcash receipt image
            $table->string('status')->default('pending'); // pending, verified
            $table->date('payment_date');
            $table->string('payment_type')->nullable();
            $table->string('payment_method')->default('Gcash');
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
