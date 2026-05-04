<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Keluhan;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'pesertas';

    protected $fillable = [
        'nik',
        'nama_peserta',
        'alamat',
        'no_telp',
        'email',
        'no_bpjs',      // 🔥 tambah
        'kelas_bpjs',   // 🔥 tambah
        'status',
    ];

    protected $primaryKey = 'id';

    public function keluhan()
    {
        return $this->hasMany(Keluhan::class, 'id_peserta', 'id');
    }
}