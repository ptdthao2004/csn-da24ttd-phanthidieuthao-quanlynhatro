<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename tables
        Schema::rename('nha_tros', 'houses');
        Schema::rename('phong_tros', 'rooms');
        Schema::rename('sinh_viens', 'students');
        Schema::rename('yeu_cau_lien_hes', 'contacts');

        // Rename houses columns
        Schema::table('houses', function (Blueprint $table) {
            $table->renameColumn('ten_nha_tro', 'name');
            $table->renameColumn('dia_chi', 'address');
            $table->renameColumn('so_dien_thoai', 'phone');
            $table->renameColumn('mo_ta', 'description');
        });

        // Rename rooms columns
        Schema::table('rooms', function (Blueprint $table) {
            $table->renameColumn('nha_tro_id', 'house_id');
            $table->renameColumn('ten_phong', 'room_name');
            $table->renameColumn('dien_tich', 'area');
            $table->renameColumn('gia_thue', 'price');
            $table->renameColumn('tien_ich', 'amenities');
            $table->renameColumn('trang_thai', 'status');
            $table->renameColumn('mo_ta', 'description');
        });

        // Rename students columns
        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('ho_ten', 'full_name');
            $table->renameColumn('so_dien_thoai', 'phone');
            $table->renameColumn('truong_hoc', 'school');
        });

        // Rename contacts columns
        Schema::table('contacts', function (Blueprint $table) {
            $table->renameColumn('sinh_vien_id', 'student_id');
            $table->renameColumn('phong_tro_id', 'room_id');
            $table->renameColumn('noi_dung', 'message');
            $table->renameColumn('trang_thai', 'status');
            $table->renameColumn('phan_hoi', 'response');
            $table->renameColumn('ten_nguoi_lien_he', 'contact_name');
            $table->renameColumn('email_lien_he', 'contact_email');
            $table->renameColumn('so_dien_thoai_lien_he', 'contact_phone');
            $table->renameColumn('loai_yeu_cau', 'request_type');
        });

        // Rename users phone column
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('so_dien_thoai', 'phone');
        });
    }

    public function down(): void
    {
        // Restore users column
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('phone', 'so_dien_thoai');
        });

        // Restore contacts columns
        Schema::table('contacts', function (Blueprint $table) {
            $table->renameColumn('student_id', 'sinh_vien_id');
            $table->renameColumn('room_id', 'phong_tro_id');
            $table->renameColumn('message', 'noi_dung');
            $table->renameColumn('status', 'trang_thai');
            $table->renameColumn('response', 'phan_hoi');
            $table->renameColumn('contact_name', 'ten_nguoi_lien_he');
            $table->renameColumn('contact_email', 'email_lien_he');
            $table->renameColumn('contact_phone', 'so_dien_thoai_lien_he');
            $table->renameColumn('request_type', 'loai_yeu_cau');
        });

        // Restore students columns
        Schema::table('students', function (Blueprint $table) {
            $table->renameColumn('full_name', 'ho_ten');
            $table->renameColumn('phone', 'so_dien_thoai');
            $table->renameColumn('school', 'truong_hoc');
        });

        // Restore rooms columns
        Schema::table('rooms', function (Blueprint $table) {
            $table->renameColumn('house_id', 'nha_tro_id');
            $table->renameColumn('room_name', 'ten_phong');
            $table->renameColumn('area', 'dien_tich');
            $table->renameColumn('price', 'gia_thue');
            $table->renameColumn('amenities', 'tien_ich');
            $table->renameColumn('status', 'trang_thai');
            $table->renameColumn('description', 'mo_ta');
        });

        // Restore houses columns
        Schema::table('houses', function (Blueprint $table) {
            $table->renameColumn('name', 'ten_nha_tro');
            $table->renameColumn('address', 'dia_chi');
            $table->renameColumn('phone', 'so_dien_thoai');
            $table->renameColumn('description', 'mo_ta');
        });

        // Restore table names
        Schema::rename('contacts', 'yeu_cau_lien_hes');
        Schema::rename('students', 'sinh_viens');
        Schema::rename('rooms', 'phong_tros');
        Schema::rename('houses', 'nha_tros');
    }
};
