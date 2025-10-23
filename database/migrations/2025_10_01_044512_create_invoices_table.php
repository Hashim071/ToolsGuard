<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();   // e.g. INV-12345-1
            $table->date('invoice_date')->nullable();

            // Billed To
            $table->string('billed_name')->nullable();
            $table->string('billed_address')->nullable();
            $table->string('billed_email')->nullable();
            $table->string('billed_phone')->nullable();

            // From / Company Info
            $table->string('from_name')->nullable();
            $table->string('from_address')->nullable();
            $table->string('from_email')->nullable();

            // Extra info (from client design)
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('payment_mode')->nullable(); // cash, card, bank

            // Totals
            $table->decimal('sub_total', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2)->default(0);

            $table->boolean('is_paid')->default(0); // 0 = Unpaid, 1 = Paid

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
