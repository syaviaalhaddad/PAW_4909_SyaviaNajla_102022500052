<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'member';
    protected $primaryKey = 'id';
    public $timestamps = false; // Jika tabel tidak memiliki kolom created_at & updated_at

    protected $fillable = [
        'kode_member',
        'nama_lengkap',
        'email',
        'no_telepon',
        'id_level',
        'status',
        'alamat',
        'total_transaksi'
    ];

    // Relasi ke tabel level member
    public function level()
    {
        return $this->belongsTo(LevelMember::class, 'id_level', 'id_level');
    }
}