<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SinhVien extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'email',
        'school',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'student_id');
    }
}
