<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
            ALTER TABLE rooms
            MODIFY status ENUM(
                'con_phong',
                'da_thue',
                'ngung_kinh_doanh'
            ) NOT NULL DEFAULT 'con_phong'
        ");
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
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
};
