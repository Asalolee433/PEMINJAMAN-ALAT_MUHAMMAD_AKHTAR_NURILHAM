<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Alat extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_alat',
        'stok',
    ];

    public function kategori()
    {
        return $this->BelongsTo(Kategori::class);
    }
}
