<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservasiController extends Controller
{
    public function create(Kamar $kamar)
    {
        return view('reservasi.create', compact('kamar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Add default status
        $validated['status'] = 'pending';

        $reservasi = Reservasi::create($validated);

        // Update kamar status to 'dipesan' (booked)
        $kamar = Kamar::find($validated['kamar_id']);
        $kamar->update(['status' => 'dipesan']);

        return redirect()->route('reservasi.success', $reservasi)->with('success', 'Reservasi berhasil dibuat!');
    }

    public function success(Reservasi $reservasi)
    {
        $reservasi->load('kamar');
        return view('reservasi.success', compact('reservasi'));
    }

    public function print(Reservasi $reservasi)
    {
        $reservasi->load('kamar');
        return view('reservasi.print', compact('reservasi'));
    }
}

