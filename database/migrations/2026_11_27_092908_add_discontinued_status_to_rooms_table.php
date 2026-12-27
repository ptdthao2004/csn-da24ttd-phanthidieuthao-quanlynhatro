<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE rooms
            MODIFY status ENUM(
                'con_phong',
                'da_thue',
                'bao_tri',
                'ngung_kinh_doanh'
            ) NOT NULL DEFAULT 'con_phong'
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE rooms
            MODIFY status ENUM(
                'con_phong',
                'da_thue',
                'bao_tri'
            ) NOT NULL DEFAULT 'con_phong'
        ");
    }
};
