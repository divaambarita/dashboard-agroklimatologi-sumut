<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Iklim;
use Illuminate\Support\Facades\DB;

class IklimSeeder extends Seeder
{
    public function run()
    {
        // 1. Kosongkan tabel (pastikan nama tabel sudah 'iklim')
        DB::table('iklim')->truncate();

        $filePath = database_path('data/iklim_sumut.csv');

        if (!file_exists($filePath)) {
            $this->command->error("File tidak ditemukan di: $filePath");
            return;
        }

        $file = fopen($filePath, 'r');

        // Ambil header (baris pertama)
        fgetcsv($file);

        $this->command->info("Memulai proses impor data...");

        while (($data = fgetcsv($file, 2000, ",")) !== FALSE) {

            // LOGIKA PENGAMAN: Jika kolom tanggal ($data[0]) kosong, lompati baris ini
            if (empty($data[0]) || $data[0] == '') {
                continue;
            }

            try {
                Iklim::create([
                    'tanggal'     => $data[0],
                    'kabupaten'   => $data[1],
                    'curah_hujan' => (float)($data[2] ?? 0),
                    'suhu'        => (float)($data[3] ?? 0),
                    'kelembapan'  => (float)($data[4] ?? 0),
                    'wilayah'     => $data[5],
                    'lat'         => $data[6],
                    'lng'         => $data[7],
                ]);
            } catch (\Exception $e) {
                // Jika satu baris gagal, cetak pesan error tapi lanjut ke baris berikutnya
                $this->command->warn("Gagal mengimpor baris tanggal: " . ($data[0] ?? 'kosong'));
            }
        }

        fclose($file);
        $this->command->info("Selesai! Data berhasil diimpor.");
    }
}
