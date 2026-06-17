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
        // Islemin hangi kullaniciya ait oldugunu tutan iliski
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        // Islemin hangi kategoriye ait oldugunu tutan iliski
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        // Gelir veya gider miktari
        $table->decimal('amount', 10, 2);
        // Islemin tipi: income veya expense
        $table->enum('type', ['income', 'expense']);
        // Islemin gerceklesme tarihi
        $table->date('transaction_date');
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
