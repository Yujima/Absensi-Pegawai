<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Absensi extends Model
{
    protected $fillable = [
        'pegawai_id',
        'tanggal',
        'status',
        'waktu_hadir',
        'waktu_pulang',
    ];

    protected $casts = [
        'waktu_hadir'  => 'datetime:Y-m-d H:i:s',
        'waktu_pulang' => 'datetime:Y-m-d H:i:s',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function tanggalCarbon(): Carbon
    {
        return Carbon::parse($this->tanggal)->startOfDay();
    }

    public function durasiMenit(): ?int
    {
        if (! $this->waktu_hadir || ! $this->waktu_pulang) {
            return null;
        }

        return max(0, intdiv($this->waktu_pulang->getTimestamp() - $this->waktu_hadir->getTimestamp(), 60));
    }
}
