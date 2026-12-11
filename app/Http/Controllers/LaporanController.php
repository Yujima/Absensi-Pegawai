<?php

namespace App\Http\Controllers;

use App\Services\LaporanKehadiran;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function __construct(private LaporanKehadiran $layanan)
    {
    }

    public function mingguan(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $acuan   = isset($data['tanggal']) ? Carbon::createFromFormat('!Y-m-d', $data['tanggal']) : today();
        $mulai   = $acuan->copy()->startOfWeek(CarbonInterface::MONDAY);
        $selesai = $mulai->copy()->addDays(6);
        $laporan = $this->layanan->buat($mulai, $selesai);
        $periode = $this->tanggal($mulai) . ' – ' . $this->tanggal($selesai);

        if ($request->query('export') === 'csv') {
            return $this->unduhCsv('laporan-mingguan-' . $mulai->toDateString() . '.csv', 'Laporan Kehadiran Mingguan', $periode, $laporan);
        }

        $berikutnya = $mulai->copy()->addWeek();

        return view('laporan', [
            'jenis'      => 'mingguan',
            'judul'      => 'Laporan Kehadiran Mingguan',
            'periode'    => $periode,
            'laporan'    => $laporan,
            'sebelumnya' => route('laporan.mingguan', ['tanggal' => $mulai->copy()->subWeek()->toDateString()]),
            'berikutnya' => $berikutnya->greaterThan(today()) ? null : route('laporan.mingguan', ['tanggal' => $berikutnya->toDateString()]),
            'unduh'      => route('laporan.mingguan', ['tanggal' => $mulai->toDateString(), 'export' => 'csv']),
            'filter'     => [
                'aksi'  => route('laporan.mingguan'),
                'nama'  => 'tanggal',
                'tipe'  => 'date',
                'label' => 'Pilih tanggal dalam minggu',
                'nilai' => $mulai->toDateString(),
            ],
        ]);
    }

    public function bulanan(Request $request)
    {
        $data = $request->validate([
            'bulan' => 'nullable|date_format:Y-m',
        ]);

        $mulai   = isset($data['bulan']) ? Carbon::createFromFormat('!Y-m', $data['bulan'])->startOfMonth() : today()->startOfMonth();
        $selesai = $mulai->copy()->endOfMonth()->startOfDay();
        $laporan = $this->layanan->buat($mulai, $selesai);
        $periode = $mulai->copy()->locale('id')->translatedFormat('F Y');

        if ($request->query('export') === 'csv') {
            return $this->unduhCsv('laporan-bulanan-' . $mulai->format('Y-m') . '.csv', 'Laporan Kehadiran Bulanan', $periode, $laporan);
        }

        $berikutnya = $mulai->copy()->addMonthNoOverflow();

        return view('laporan', [
            'jenis'      => 'bulanan',
            'judul'      => 'Laporan Kehadiran Bulanan',
            'periode'    => $periode,
            'laporan'    => $laporan,
            'sebelumnya' => route('laporan.bulanan', ['bulan' => $mulai->copy()->subMonthNoOverflow()->format('Y-m')]),
            'berikutnya' => $berikutnya->greaterThan(today()) ? null : route('laporan.bulanan', ['bulan' => $berikutnya->format('Y-m')]),
            'unduh'      => route('laporan.bulanan', ['bulan' => $mulai->format('Y-m'), 'export' => 'csv']),
            'filter'     => [
                'aksi'  => route('laporan.bulanan'),
                'nama'  => 'bulan',
                'tipe'  => 'month',
                'label' => 'Pilih bulan',
                'nilai' => $mulai->format('Y-m'),
            ],
        ]);
    }

    private function tanggal(CarbonInterface $tanggal): string
    {
        return $tanggal->copy()->locale('id')->translatedFormat('d F Y');
    }

    private function unduhCsv(string $namaBerkas, string $judul, string $periode, array $laporan)
    {
        return response()->streamDownload(function () use ($judul, $periode, $laporan) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $tulis = function (array $baris) use ($out) {
                if ($baris === []) {
                    fwrite($out, "\r\n");
                    return;
                }
                fputcsv($out, array_map(fn ($v) => self::amankan($v), $baris), ';', '"', '\\');
            };

            $tulis([$judul]);
            $tulis(['Periode', $periode]);
            $tulis(['Hari kerja berjalan', $laporan['hari_kerja_total']]);
            $tulis([]);
            $tulis(['No', 'Nama Pegawai', 'Hari Kerja', 'Hadir', 'Absen', 'Terlambat', 'Total Jam Kerja', 'Persentase Kehadiran']);

            foreach ($laporan['rows'] as $i => $r) {
                $tulis([
                    $i + 1,
                    $r['pegawai']->nama_pegawai,
                    $r['hari_kerja'],
                    $r['hadir'],
                    $r['absen'],
                    $r['terlambat'],
                    $r['menit'] > 0 ? $r['durasi'] : '',
                    $r['persen'] === null ? '' : $r['persen'] . '%',
                ]);
            }

            fclose($out);
        }, $namaBerkas, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function amankan(mixed $nilai): string
    {
        $teks = (string) $nilai;

        if ($teks !== '' && in_array($teks[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $teks;
        }

        return $teks;
    }
}
