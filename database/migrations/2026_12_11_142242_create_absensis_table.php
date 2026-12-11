<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status')->default('Absen');
            $table->dateTime('waktu_hadir')->nullable();
            $table->dateTime('waktu_pulang')->nullable();
            $table->timestamps();

            $table->unique(['pegawai_id', 'tanggal']);
            $table->index('tanggal');
        });

        DB::table('pegawais')
            ->whereNotNull('waktu_hadir')
            ->orderBy('id')
            ->each(function ($pegawai) {
                DB::table('absensis')->insert([
                    'pegawai_id'   => $pegawai->id,
                    'tanggal'      => substr($pegawai->waktu_hadir, 0, 10),
                    'status'       => $pegawai->status_kehadiran,
                    'waktu_hadir'  => $pegawai->waktu_hadir,
                    'waktu_pulang' => $pegawai->waktu_pulang,
                    'created_at'   => now()->format('Y-m-d H:i:s'),
                    'updated_at'   => now()->format('Y-m-d H:i:s'),
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
