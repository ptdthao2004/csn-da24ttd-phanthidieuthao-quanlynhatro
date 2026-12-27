<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HinhAnhPhongTro extends Model
{
    protected $table = 'room_images';

    protected $fillable = [
        'room_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function phongTro(): BelongsTo
    {
        return $this->belongsTo(PhongTro::class, 'room_id');
    }
}
