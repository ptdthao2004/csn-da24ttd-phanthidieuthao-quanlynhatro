<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('yeu_cau_lien_hes', function (Blueprint $table) {
            $table->unsignedBigInteger('sinh_vien_id')->nullable()->change();

            $table->string('ten_nguoi_lien_he', 100)->nullable();
            $table->string('email_lien_he')->nullable();
            $table->string('so_dien_thoai_lien_he', 20)->nullable();

            $table->enum('loai_yeu_cau', ['lien_he', 'dat_phong'])
                ->default('lien_he');
        });
    }

    public function down(): void
    {
        Schema::table('yeu_cau_lien_hes', function (Blueprint $table) {
            $table->dropColumn([
                'ten_nguoi_lien_he',
                'email_lien_he',
                'so_dien_thoai_lien_he',
                'loai_yeu_cau',
            ]);

            $table->unsignedBigInteger('sinh_vien_id')->nullable(false)->change();
        });
    }
};
