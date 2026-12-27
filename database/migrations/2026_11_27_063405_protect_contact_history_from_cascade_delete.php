<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropForeign(['student_id']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->foreign('room_id', 'contacts_room_id_restrict_foreign')
                ->references('id')
                ->on('rooms')
                ->restrictOnDelete();

            $table->foreign('student_id', 'contacts_student_id_restrict_foreign')
                ->references('id')
                ->on('students')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropForeign(['student_id']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->foreign('room_id', 'yeu_cau_lien_hes_phong_tro_id_foreign')
                ->references('id')
                ->on('rooms')
                ->cascadeOnDelete();

            $table->foreign('student_id', 'yeu_cau_lien_hes_sinh_vien_id_foreign')
                ->references('id')
                ->on('students')
                ->cascadeOnDelete();
        });
    }
};
