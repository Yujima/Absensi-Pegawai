<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hariKerja = config('absensi.hari_kerja');

        foreach (Pegawai::all() as $pegawai) {
            for ($i = 35; $i >= 1; $i--) {
                $tanggal = today()->subDays($i);

                if (! in_array($tanggal->isoWeekday(), $hariKerja, true)) {
                    continue;
                }
                if (random_int(1, 100) > 88) {
                    continue;
                }

                Absensi::create([
                    'pegawai_id'   => $pegawai->id,
                    'tanggal'      => $tanggal->toDateString(),
                    'status'       => 'Pulang',
                    'waktu_hadir'  => $tanggal->copy()->setTime(7, 30)->addMinutes(random_int(0, 75)),
                    'waktu_pulang' => $tanggal->copy()->setTime(16, 0)->addMinutes(random_int(0, 90)),
                ]);
            }
        }
    }
}
