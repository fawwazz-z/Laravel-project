<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
           $data = [
            'nama' => 'Fawwaz Labib',
            'kelas' => 'XI PPLG 2',
            'sekolah' => 'SMK RUS'
        ];
        return view('profil',['title' => "Profil"], $data);
    }
}