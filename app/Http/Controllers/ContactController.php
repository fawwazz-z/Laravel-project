<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
   public function index()
   {
        $data = [
            'email' => 'fawwaz@gmail.com',
            'no' => '087718601129'
        ];
        return view('kontak',['title' => "Kontak"], $data);
   }
}
