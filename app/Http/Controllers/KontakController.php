<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KontakController extends Controller
{
    function index() {
        return view('kontak');
    }
    
    function kirim(Request $request){
        $nama = $request->nama;
        $email = $request->email;
        $no_hp = $request->no_hp;
        $pesan = $request->pesan;

        $text = "Halo! Saya *$nama*\n\n📧 Email: $email\n📱 WhatsApp: $no_hp\n\n💬 Pesan:\n$pesan";
        $no_tujuan = "6285643072750";
        $url = "https://api.whatsapp.com/send?phone=" . $no_tujuan . "&text=" . urlencode($text);

        return redirect()->away($url);
    }
}