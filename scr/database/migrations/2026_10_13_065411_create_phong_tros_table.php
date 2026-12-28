```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('phong_tros', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nha_tro_id')
                  ->constrained('nha_tros')
                  ->cascadeOnDelete();

            $table->string('ten_phong');
            $table->decimal('dien_tich', 8, 2)->nullable();
            $table->decimal('gia_thue', 12, 0);
            $table->text('tien_ich')->nullable();

            $table->enum('trang_thai', [
                'con_phong',
                'da_thue',
                'bao_tri',
                'ngung_kinh_doanh'
            ])->default('con_phong');

            $table->text('mo_ta')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phong_tros');
    }
};
