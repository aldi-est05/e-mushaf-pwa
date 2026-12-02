<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAyatProgress extends Model
{
    protected $table = 'user_ayat_progress';

    protected $fillable = [
        'user_id',
        'ayat_id',
        'is_memorized',
    ];

    protected function casts(): array
    {
        return [
            'is_memorized' => 'boolean',
        ];
    }

    public function ayat(): BelongsTo
    {
        return $this->belongsTo(Ayat::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
