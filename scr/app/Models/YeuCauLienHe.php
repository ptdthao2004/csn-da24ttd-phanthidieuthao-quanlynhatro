<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class YeuCauLienHe extends Model
{
    protected $table = 'contacts';

    protected $fillable = [
        'student_id',
        'room_id',
        'message',
        'status',
        'response',
        'contact_name',
        'contact_email',
        'contact_phone',
        'request_type',
        'agreed_rent',
        'move_in_date',
        'rental_terms',
        'confirmed_at',
        'deposit_amount',
        'deposit_status',
        'deposit_paid_at',
        'contract_months',
        'contract_end_date',
    ];

    protected function casts(): array
    {
        return [
            'agreed_rent' => 'decimal:2',
            'move_in_date' => 'date',
            'confirmed_at' => 'datetime',
            'deposit_paid_at' => 'datetime',
            'deposit_amount' => 'decimal:2',
            'contract_months' => 'integer',
            'contract_end_date' => 'date',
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

    public function rental(): HasOne
    {
        return $this->hasOne(Rental::class, 'contact_id');
    }
}
