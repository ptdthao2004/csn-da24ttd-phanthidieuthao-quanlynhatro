<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('contact_id')
                ->unique()
                ->constrained('contacts')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->decimal('rent_amount', 12, 2);
            $table->decimal('deposit_amount', 12, 2);

            $table->date('move_in_date');
            $table->date('contract_end_date');
            $table->date('actual_move_out_date')->nullable();

            $table->enum('status', ['active', 'completed'])
                ->default('active');

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['room_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
