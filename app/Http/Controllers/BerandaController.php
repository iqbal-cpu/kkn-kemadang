<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    // Data contoh. Nanti pindahkan ke database (model + Filament).
    public function __invoke()
    {
        return view('beranda', [
            'angka' => ['Penduduk' => 0, 'Kepala keluarga' => 0, 'RT' => 0, 'UMKM' => 0],
            'potensi' => [
                'Pantai' => [
                    ['nama' => 'Nama pantai 1', 'isi' => 'Tulis cerita, jarak dari padukuhan, dan tips berkunjung.'],
                    ['nama' => 'Nama pantai 2', 'isi' => 'Tulis cerita, jarak dari padukuhan, dan tips berkunjung.'],
                ],
                'Kuliner' => [
                    ['nama' => 'Hasil laut', 'isi' => 'Hidangan khas yang bisa dicoba pengunjung.'],
                    ['nama' => 'Jajanan lokal', 'isi' => 'Makanan khas buatan warga.'],
                ],
                'Budaya' => [
                    ['nama' => 'Rasulan', 'isi' => 'Tulis tradisi dan waktu pelaksanaannya.'],
                    ['nama' => 'Kesenian', 'isi' => 'Tulis kesenian yang masih dilestarikan.'],
                ],
            ],
            'umkm' => [
                ['nama' => 'Warung contoh', 'jenis' => 'Kuliner', 'isi' => 'Deskripsi produk dan jam buka.', 'wa' => '628000000000'],
                ['nama' => 'Kerajinan contoh', 'jenis' => 'Kerajinan', 'isi' => 'Deskripsi produk dan harga.', 'wa' => '628000000000'],
                ['nama' => 'Homestay contoh', 'jenis' => 'Penginapan', 'isi' => 'Fasilitas dan harga per malam.', 'wa' => '628000000000'],
            ],
            'perangkat' => [
                ['nama' => 'Nama Dukuh', 'jabatan' => 'Dukuh'],
                ['nama' => 'Nama', 'jabatan' => 'Ketua RW'],
                ['nama' => 'Nama', 'jabatan' => 'Ketua RT 01'],
                ['nama' => 'Nama', 'jabatan' => 'Ketua RT 02'],
            ],
            'titik' => [-8.0930116, 110.5702042], // ganti dengan koordinat balai padukuhan
        ]);
    }
}
