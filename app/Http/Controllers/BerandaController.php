<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    // function index()
    // {
    //     $nama = 'Budi';
    //     return view('Beranda.beranda', ['namaOrang' => $nama]);
    // }
    function index()
    {
        $nama = 'Budi';
        return view('Beranda.beranda', compact('nama'));
    }
}
