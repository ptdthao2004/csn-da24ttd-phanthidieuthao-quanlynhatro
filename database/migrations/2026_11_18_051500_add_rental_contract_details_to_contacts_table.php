<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->decimal('deposit_amount', 12, 2)->nullable();
            $table->enum('deposit_status', ['unpaid', 'paid'])
                ->default('unpaid');
            $table->unsignedSmallInteger('contract_months')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->enum('payment_cycle', ['monthly', 'quarterly'])
                ->default('monthly');
            $table->text('service_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn([
                'deposit_amount',
                'deposit_status',
                'contract_months',
                'contract_end_date',
                'payment_cycle',
                'service_notes',
            ]);
        });
    }
};
