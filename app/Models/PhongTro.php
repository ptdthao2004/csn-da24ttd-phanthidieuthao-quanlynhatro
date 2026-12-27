<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhongTro extends Model
{
    protected $table = 'rooms';

    protected $fillable = [
        'house_id',
        'room_name',
        'area',
        'price',
        'amenities',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'area' => 'decimal:2',
            'price' => 'decimal:0',
        ];
    }

    public function nhaTro(): BelongsTo
    {
        return $this->belongsTo(NhaTro::class, 'house_id');
    }

    public function yeuCauLienHes(): HasMany
    {
        return $this->hasMany(YeuCauLienHe::class, 'room_id');
    }

    public function hinhAnhs(): HasMany
    {
        return $this->hasMany(HinhAnhPhongTro::class, 'room_id')
            ->orderBy('sort_order');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'room_id');
    }
}
