<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    public function index()
    {
        $labs = Laboratorium::ambilSemuaLab();

        $totalPC = 0;

        foreach ($labs as $lab) {
            $totalPC += $lab['kapasitas_pc'];
        }

        return view('lab_index', compact('labs', 'totalPC'));
    }

    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if ($lab == null) {
            abort(404);
        }

        return view('lab_detail', compact('lab'));
    }

    public function statusLab($status = null)
    {
        if ($status == null) {
            $labs = Laboratorium::ambilSemuaLab();
        } else {
            $labs = Laboratorium::filterBerdasarkanStatus($status);
        }

        $totalPC = 0;

        foreach ($labs as $lab) {
            $totalPC += $lab['kapasitas_pc'];
        }

        return view('lab_index', compact('labs', 'totalPC'));
    }
}
