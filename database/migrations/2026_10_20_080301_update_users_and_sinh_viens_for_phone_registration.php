<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();

            $table->string('so_dien_thoai', 20)
                ->nullable()
                ->unique();
        });

        Schema::table('sinh_viens', function (Blueprint $table) {
            $table->dropUnique('sinh_viens_ma_sinh_vien_unique');
            $table->dropColumn('ma_sinh_vien');
        });
    }

    public function down(): void
    {
        Schema::table('sinh_viens', function (Blueprint $table) {
            $table->string('ma_sinh_vien', 30)->nullable()->unique();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_so_dien_thoai_unique');
            $table->dropColumn('so_dien_thoai');

            $table->string('email')->nullable(false)->change();
        });
    }
};
