<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPinjam extends Model
{
    protected $table = 'detail_pinjams';
    protected $fillable = ['pinjam_id', 'kode_buku', 'jml_pinjam', 'status'];
}
