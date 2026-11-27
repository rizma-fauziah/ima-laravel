<?php

namespace App\Models;

class Laboratorium
{
    private static $data = [
        [
            'kode_lab' => 'LAB001',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Pak Andi',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, Proyektor, AC'
        ],
        [
            'kode_lab' => 'LAB002',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Bu Siti',
            'kapasitas_pc' => 25,
            'status' => 'Maintenance',
            'fasilitas' => 'Komputer, Router, Switch'
        ],
        [
            'kode_lab' => 'LAB003',
            'nama_lab' => 'Lab Multimedia',
            'penanggung_jawab' => 'Pak Budi',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, Kamera, Proyektor'
        ],
        [
            'kode_lab' => 'LAB004',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Bu Rina',
            'kapasitas_pc' => 28,
            'status' => 'Tersedia',
            'fasilitas' => 'Komputer, Server, AC'
        ],
        [
            'kode_lab' => 'LAB005',
            'nama_lab' => 'Lab Sistem Operasi',
            'penanggung_jawab' => 'Pak Dedi',
            'kapasitas_pc' => 20,
            'status' => 'Maintenance',
            'fasilitas' => 'Komputer, Proyektor'
        ],
    ];

    // Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$data;
    }

    // Mencari laboratorium berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$data as $lab) {
            if ($lab['kode_lab'] == $kode) {
                return $lab;
            }
        }

        return null;
    }

    // Memfilter laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        return array_filter(self::$data, function ($lab) use ($status) {
            return $lab['status'] == $status;
        });
    }
}
