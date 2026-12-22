<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengarang extends Model
{
    use HasFactory;

    
    protected $table = 'pengarangs';
    protected $fillable = [
        'nama',
        'kebangsaan',
        'biodata',
    ];

    
    public function books(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}