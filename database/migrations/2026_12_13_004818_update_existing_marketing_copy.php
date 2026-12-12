<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $changes = [
            'leasehold' => ['note' => [
                'Catatan: proyeksi pendapatan sewa bersifat estimasi dan berbeda dengan jaminan pendapatan. Perhitungan belum memasukkan pajak, biaya notaris, dan biaya transaksi lain. Status kepemilikan WNA/WNI mengikuti ketentuan hukum yang berlaku dan akan dikonfirmasi oleh tim legal sebelum akad.',
                'Catatan: proyeksi pendapatan sewa bersifat estimasi dan berbeda dengan jaminan pendapatan. Perhitungan belum memasukkan pajak, biaya notaris, dan biaya transaksi lain.',
            ]],
            'market' => ['note' => [
                'Catatan: proyeksi pendapatan sewa pada kalkulator ROI & BEP di atas tidak didasarkan pada klaim tingkat hunian atau kenaikan nilai properti kawasan ini, melainkan pada asumsi tarif & okupansi resmi — lihat bagian ROI & BEP Calculator.',
                'Catatan: proyeksi pendapatan sewa pada kalkulator ROI & BEP tidak didasarkan pada klaim tingkat hunian atau kenaikan nilai properti kawasan ini, melainkan pada asumsi tarif dan okupansi resmi.',
            ]],
            'developer' => ['note' => [
                'PBG (Persetujuan Bangunan Gedung) telah terbit. Informasi Perjanjian Kontrak Awal (PPSM), notaris, dan hak pelanggan akan dijelaskan lengkap oleh tim legal sebelum proses akad.',
                'PBG (Persetujuan Bangunan Gedung) telah terbit. Informasi Perjanjian Pengikatan Jual Beli (PPJB), notaris, dan hak pelanggan akan dijelaskan lengkap oleh tim legal sebelum proses akad.',
            ]],
            'facilities' => ['text' => [
                'Swimming pool tersedia pada Fase 1 dan gratis digunakan oleh penghuni. Coffee shop, studio gym, laundry room, dan meeting room direncanakan hadir pada Fase 2 untuk menunjang kebutuhan dan aktifitas penghuni Bale Haven.',
                'Swimming pool tersedia pada Fase 1 dan gratis digunakan oleh penghuni. Coffee shop, studio gym, laundry room, dan meeting room direncanakan hadir pada Fase 2 untuk menunjang kebutuhan dan aktivitas penghuni Bale Haven.',
            ]],
            'contact' => ['disclaimer' => [
                'Gambar & render bersifat ilustrasi. Angka investasi adalah estimasi, bukan jaminan hasil.',
                'Gambar & render bersifat ilustrasi. Angka investasi adalah estimasi, bukan jaminan hasil, kecuali jaminan sewa 8% selama 12 bulan pertama sesuai PPJB.',
            ]],
        ];

        foreach ($changes as $group => $fields) {
            $row = DB::table('settings')->where('key', $group)->first();
            if (! $row || ! $row->value) {
                continue;
            }
            $values = json_decode($row->value, true, 512, JSON_THROW_ON_ERROR);
            $changed = false;
            foreach ($fields as $field => [$old, $new]) {
                if (($values[$field] ?? null) === $old) {
                    $values[$field] = $new;
                    $changed = true;
                }
            }
            if ($changed) {
                DB::table('settings')->where('key', $group)->where('value', $row->value)->update([
                    'value' => json_encode($values, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Content changes are not reverted to avoid overwriting later CMS edits.
    }
};
