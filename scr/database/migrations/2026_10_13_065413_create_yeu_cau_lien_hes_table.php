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
        Schema::create('yeu_cau_lien_hes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sinh_vien_id')
                  ->constrained('sinh_viens')
                  ->cascadeOnDelete();

            $table->foreignId('phong_tro_id')
                  ->constrained('phong_tros')
                  ->cascadeOnDelete();

            $table->text('noi_dung');

            $table->enum('trang_thai', [
                'cho_xu_ly',
                'da_phan_hoi',
                'da_huy'
            ])->default('cho_xu_ly');

            $table->text('phan_hoi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yeu_cau_lien_hes');
    }
};
