

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Cho phép hồ sơ sinh viên không cần tài khoản đăng nhập
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        // Bổ sung thông tin thỏa thuận thuê
        Schema::table('contacts', function (Blueprint $table) {
            $table->decimal('agreed_rent', 12, 2)->nullable();
            $table->date('move_in_date')->nullable();
            $table->text('rental_terms')->nullable();
            $table->timestamp('confirmed_at')->nullable();
        });

        // Bổ sung trạng thái hoàn tất (chỉ áp dụng cho MySQL)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE contacts
                MODIFY status ENUM(
                    'cho_xu_ly',
                    'da_phan_hoi',
                    'da_huy',
                    'da_hoan_tat'
                ) NOT NULL DEFAULT 'cho_xu_ly'
            ");
        }
    }

    public function down(): void
    {
        // Không rollback nếu đã có hồ sơ không gắn tài khoản
        if (DB::table('students')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Không thể rollback: đang có hồ sơ sinh viên không gắn tài khoản.'
            );
        }

        // Không rollback nếu đã có yêu cầu hoàn tất
        if (DB::table('contacts')->where('status', 'da_hoan_tat')->exists()) {
            throw new RuntimeException(
                'Không thể rollback: đang có yêu cầu thuê đã hoàn tất.'
            );
        }

        // Thu hồi trạng thái ENUM chỉ trên MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE contacts
                MODIFY status ENUM(
                    'cho_xu_ly',
                    'da_phan_hoi',
                    'da_huy'
                ) NOT NULL DEFAULT 'cho_xu_ly'
            ");
        }

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn([
                'agreed_rent',
                'move_in_date',
                'rental_terms',
                'confirmed_at',
            ]);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
