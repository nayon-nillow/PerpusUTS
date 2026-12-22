<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjam extends Model
{
    protected $table = 'pinjams';
    protected $fillable = ['tanggal_pinjam', 'tanggal_kembali', 'nim', 'pegawai_id'];

    public function details()
    {
        return $this->hasMany(DetailPinjam::class, 'pinjam_id', 'id');
    }
}
