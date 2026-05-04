<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Peserta;
use App\Models\User;

class Keluhan extends Model
{
    use HasFactory;

    protected $table = 'keluhans';
    protected $primaryKey = 'id_keluhan';

    protected $fillable = [
        'id_peserta',
        'id_admin',
        'tanggal_keluhan',
        'jenis_keluhan',
        'deskripsi_keluhan',
        'status_keluhan',
    ];

    // CAST
    protected $casts = [
        'status_keluhan' => 'integer',
        'tanggal_keluhan' => 'date',
    ];
    protected $appends = ['status_text'];

    // RELASI PESERTA
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id');
    }

    // RELASI ADMIN
    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }

    //  ACCESSOR STATUS TEXT
    public function getStatusTextAttribute()
    {
        return match ($this->status_keluhan) {
            0 => 'Menunggu',
            1 => 'Diproses',
            2 => 'Selesai',
            default => 'Tidak Diketahui',
        };
    }
}