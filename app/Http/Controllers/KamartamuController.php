<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamartamuController extends Controller
{
    public function index() {
        $kamars = Kamar::where('status', 'tersedia')
                      ->orderByRaw('CAST(nomor_kamar AS UNSIGNED)')
                      ->get();
        return view('kamar.kamar', compact('kamars'));
    }
}
