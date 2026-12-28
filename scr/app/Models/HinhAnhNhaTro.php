<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HinhAnhNhaTro extends Model
{
    protected $table = 'house_images';

    protected $fillable = [
        'house_id',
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

    public function nhaTro(): BelongsTo
    {
        return $this->belongsTo(NhaTro::class, 'house_id');
    }
}
