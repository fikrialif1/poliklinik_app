<?php

use Carbon\Carbon;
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
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->date('tanggal_jadwal')->nullable()->after('id_jadwal');
        });

        // Pemetaan nama hari Indonesia ke Carbon dayOfWeek (0 = Minggu .. 6 = Sabtu)
        $hariMap = [
            'Minggu' => 0,
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
            'Sabtu' => 6,
        ];

        // Backfill data lama: isi tanggal_jadwal dengan kemunculan hari jadwal terdekat >= created_at
        $rows = DB::table('daftar_poli')
            ->whereNull('tanggal_jadwal')
            ->get(['id', 'id_jadwal', 'created_at']);

        foreach ($rows as $row) {
            $jadwal = DB::table('jadwal_periksa')
                ->where('id', $row->id_jadwal)
                ->first(['hari']);

            if (!$jadwal || !isset($hariMap[$jadwal->hari])) {
                continue;
            }

            $baseDate = $row->created_at
                ? Carbon::parse($row->created_at)->startOfDay()
                : Carbon::now()->startOfDay();

            $targetDay = $hariMap[$jadwal->hari];
            $daysUntil = ($targetDay - $baseDate->dayOfWeek + 7) % 7;
            $tanggalJadwal = $baseDate->copy()->addDays($daysUntil)->toDateString();

            DB::table('daftar_poli')
                ->where('id', $row->id)
                ->update(['tanggal_jadwal' => $tanggalJadwal]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daftar_poli', function (Blueprint $table) {
            $table->dropColumn('tanggal_jadwal');
        });
    }
};
