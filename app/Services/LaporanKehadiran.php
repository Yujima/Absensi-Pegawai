<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Pegawai;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Carbon;

class LaporanKehadiran
{
    private const NAMA_HARI = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public function buat(CarbonInterface $mulai, CarbonInterface $selesai): array
    {
        $hariKerja = array_map('intval', config('absensi.hari_kerja'));
        $jamMasuk  = (string) config('absensi.jam_masuk');

        $mulai   = Carbon::instance($mulai)->startOfDay();
        $selesai = Carbon::instance($selesai)->startOfDay();
        $hariIni = today();
        $sampai  = $selesai->greaterThan($hariIni) ? $hariIni->copy() : $selesai->copy();
        $sampaiStr = $sampai->toDateString();

        $hari = collect(CarbonPeriod::create($mulai, $selesai))
            ->map(fn ($d) => Carbon::instance($d)->startOfDay())
            ->values();

        $catatan = Absensi::whereBetween('tanggal', [$mulai->toDateString(), $selesai->toDateString()])
            ->get()
            ->groupBy('pegawai_id')
            ->map(fn ($grup) => $grup->keyBy('tanggal'));

        $baris = [];
        $total = ['hari_kerja' => 0, 'hadir_kerja' => 0, 'hadir' => 0, 'absen' => 0, 'terlambat' => 0, 'menit' => 0];

        foreach (Pegawai::orderBy('nama_pegawai')->get() as $pegawai) {
            $milik = $catatan->get($pegawai->id, collect());

            $awal = $pegawai->created_at
                ? Carbon::instance($pegawai->created_at)->startOfDay()
                : $mulai->copy();
            if ($milik->isNotEmpty()) {
                $tertua = Carbon::parse($milik->keys()->min())->startOfDay();
                if ($tertua->lessThan($awal)) {
                    $awal = $tertua;
                }
            }
            $awalStr = $awal->toDateString();

            $hariKerjaPegawai = 0;
            $hadirKerja = 0;
            $hadirTotal = 0;
            $terlambat  = 0;
            $menit      = 0;
            $harian     = [];

            foreach ($hari as $d) {
                $s     = $d->toDateString();
                $kerja = in_array($d->isoWeekday(), $hariKerja, true);

                if ($s > $sampaiStr || $s < $awalStr) {
                    $harian[$s] = ['kode' => 'belum', 'hadir' => null, 'pulang' => null];
                    continue;
                }

                if ($kerja) {
                    $hariKerjaPegawai++;
                }

                $row = $milik->get($s);
                if ($row && $row->waktu_hadir) {
                    $hadirTotal++;
                    if ($kerja) {
                        $hadirKerja++;
                    }
                    if ($row->waktu_hadir->format('H:i') > $jamMasuk) {
                        $terlambat++;
                    }
                    $menit += $row->durasiMenit() ?? 0;
                    $harian[$s] = [
                        'kode'   => 'hadir',
                        'hadir'  => $row->waktu_hadir->format('H:i'),
                        'pulang' => $row->waktu_pulang?->format('H:i'),
                    ];
                } else {
                    $harian[$s] = ['kode' => $kerja ? 'absen' : 'libur', 'hadir' => null, 'pulang' => null];
                }
            }

            $absen = $hariKerjaPegawai - $hadirKerja;

            $baris[] = [
                'pegawai'    => $pegawai,
                'hari_kerja' => $hariKerjaPegawai,
                'hadir'      => $hadirTotal,
                'absen'      => $absen,
                'terlambat'  => $terlambat,
                'menit'      => $menit,
                'durasi'     => self::formatDurasi($menit),
                'persen'     => $hariKerjaPegawai > 0 ? (int) round($hadirKerja * 100 / $hariKerjaPegawai) : null,
                'harian'     => $harian,
            ];

            $total['hari_kerja']  += $hariKerjaPegawai;
            $total['hadir_kerja'] += $hadirKerja;
            $total['hadir']       += $hadirTotal;
            $total['absen']       += $absen;
            $total['terlambat']   += $terlambat;
            $total['menit']       += $menit;
        }

        $hariKerjaPeriode = $hari->filter(
            fn ($d) => $d->toDateString() <= $sampaiStr && in_array($d->isoWeekday(), $hariKerja, true)
        )->count();

        return [
            'mulai'            => $mulai,
            'selesai'          => $selesai,
            'hari'             => $hari,
            'hari_kerja_total' => $hariKerjaPeriode,
            'rows'             => $baris,
            'ringkasan'        => [
                'pegawai'   => count($baris),
                'hadir'     => $total['hadir'],
                'absen'     => $total['absen'],
                'terlambat' => $total['terlambat'],
                'durasi'    => self::formatDurasi($total['menit']),
                'persen'    => $total['hari_kerja'] > 0
                    ? (int) round($total['hadir_kerja'] * 100 / $total['hari_kerja'])
                    : null,
            ],
        ];
    }

    public static function formatDurasi(?int $menit): string
    {
        if (! $menit) {
            return '-';
        }

        return intdiv($menit, 60) . ' jam ' . ($menit % 60) . ' menit';
    }

    public static function labelHariKerja(): string
    {
        return collect(config('absensi.hari_kerja'))
            ->map(fn ($i) => self::NAMA_HARI[(int) $i] ?? null)
            ->filter()
            ->implode(', ');
    }
}
