<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NhaTro extends Model
{
    protected $table = 'houses';

protected $fillable = [
    'user_id',
    'name',
    'address',
    'phone',
    'description',
    'electricity_price',
    'water_price',
    'service_fee',
];
    public function chuTro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function phongTros(): HasMany
    {
        return $this->hasMany(PhongTro::class, 'house_id');
    }

    public function hinhAnhs(): HasMany
    {
        return $this->hasMany(HinhAnhNhaTro::class, 'house_id')
            ->orderBy('sort_order');
    }
}
