<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    protected $table = 'rentals';

    protected $fillable = [
        'contact_id',
        'student_id',
        'room_id',
        'rent_amount',
        'deposit_amount',
        'move_in_date',
        'contract_end_date',
        'actual_move_out_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rent_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'move_in_date' => 'date',
            'contract_end_date' => 'date',
            'actual_move_out_date' => 'date',
        ];
    }

    public function sinhVien(): BelongsTo
    {
        return $this->belongsTo(SinhVien::class, 'student_id');
    }

    public function phongTro(): BelongsTo
    {
        return $this->belongsTo(PhongTro::class, 'room_id');
    }

    public function yeuCauLienHe(): BelongsTo
    {
        return $this->belongsTo(YeuCauLienHe::class, 'contact_id');
    }
}
