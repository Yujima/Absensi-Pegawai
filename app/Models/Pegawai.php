<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_pegawai',
        'status_kehadiran',
        'waktu_hadir',
        'waktu_pulang',
        'keterangan',
    ];

    protected $casts = [
        'waktu_hadir'  => 'datetime:Y-m-d H:i:s',
        'waktu_pulang' => 'datetime:Y-m-d H:i:s',
    ];
    
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }
}
