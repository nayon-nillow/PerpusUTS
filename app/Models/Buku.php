<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
        'kode_buku', 
        'judul',  
        'tahun_terbit',  
        'pengarang_id', 
        'penerbit_id', 
        'rak_kode_rak'
    ];
}