<?php

namespace App\Models;

use StaticMethodFile;

class matakuliah
{
    //Data sumber mata kuliah disimpan di dalam model
    private static $daftar_matkul=[
        [
            'kode'=>'IF201',
            'nama'=>'Pemrograman Web Lanjut',
            'sks'=>4,
            'semester'=>4,
            'kategori'=>'Wajib',
            'dosen'=>'Septa, S.Kom., M.Kom.',
            'deskripsi'=>'mempelajari kosep arsitektur MVC, penggunaan framework laravel, pembuatan RESTful API, serta integrasi basis data modern.'
        ],
        [
            'kode'=>'IF202',
            'nama'=>'Kecerdasan Buatan (Artificial Intelligence)',
            'sks'=>3,
            'semester'=>4,
            'kategori'=>'Wajib',
            'dosen'=>'Dr. Budi Santoso, M.Kom.',
            'deskripsi'=>'mempelajari algoritma pencarian,representasi pengaturan, machine learning dasar, dan pengolahan bahasa alami.'
        ],
        [
            'kode'=>'IF205',
            'nama'=>'pengembangan game 7 teknologi imersif (AR/VR)',
            'sks'=>3,
            'semester'=>6,
            'kategori'=>'peminatan',
            'dosen'=>'Septa, S.Kom., M.Kom.',
            'deskripsi'=>'merancang dan membangun aplikasi interakktif 2D/3D serta simulasi visual reality dan augmented reality menggunakan game engine.'
        ],
        [
            'kode'=>'IF208',
            'nama'=>'keamanan jaringan & etika profesi IT',
            'sks'=>2,
            'semester'=>6,
            'kategori'=>'wajib',
            'dosen'=>'Rina Wijaya,S.Kom., M.T.',
            'deskripsi'=>'menganalisis celah keamanan sistem jaringan komputer, kriptografi, serta standar kode etik profesional di bidang teknologi informasi.'
        ],
    ];

    //Methode 1: mengambil seluruh data mata kuliah
    public static function semuaData()
    {
        return self::$daftar_matkul;
    }

    //Method 2: mencari satu mata kuliah berdasarkan kode (misal: IF201
    public Static function cariKode($kode)
    {
        foreach(self::$daftar_matkul as $mk){
            //menggunakan strtoupper agar pencarian tidak peka huruh besar/kecil (case-insentive)
            if(strtoupper($mk['kode'])===strtoupper($kode)){
                return $mk;
            }
        }
        return null;
    }
}
