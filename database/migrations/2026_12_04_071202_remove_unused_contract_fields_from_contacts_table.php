<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn([
                'payment_cycle',
                'service_notes',
                'school_snapshot',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->enum('payment_cycle', ['monthly', 'quarterly'])
                ->default('monthly');

            $table->text('service_notes')->nullable();

            $table->string('school_snapshot', 255)->nullable();
        });
    }
};
