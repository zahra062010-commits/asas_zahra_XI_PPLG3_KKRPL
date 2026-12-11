<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Projek extends Model
{
    protected $table = 'projek';

    protected $fillable = [
        'user_id',
        'nama_projek',
        'kategori',
        'peran',
        'teknologi',
        'logo',
        'deskripsi',
        'link',
        'github_link',
        'is_featured',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}