<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    /**
     * Display a listing of all reservations
     */
    public function index()
    {
        $reservasis = Reservasi::with('kamar')->orderBy('check_in', 'desc')->paginate(15);
        return view('admin.reservasi.index', compact('reservasis'));
    }

    /**
     * Show details of a specific reservation
     */
    public function show(Reservasi $reservasi)
    {
        $reservasi->load('kamar');
        return view('admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Show edit form for a reservation
     */
    public function edit(Reservasi $reservasi)
    {
        $reservasi->load('kamar');
        return view('admin.reservasi.edit', compact('reservasi'));
    }

    /**
     * Update reservation
     */
    public function update(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $old_status = $reservasi->status;
        $new_status = $validated['status'];

        $reservasi->update($validated);

        // Update kamar status based on reservation status
        if ($new_status === 'checked_in') {
            $reservasi->kamar->update(['status' => 'terisi']);
        } elseif ($new_status === 'checked_out' || $new_status === 'cancelled') {
            $reservasi->kamar->update(['status' => 'tersedia']);
        } elseif ($new_status === 'dipesan' || $new_status === 'confirmed') {
            $reservasi->kamar->update(['status' => 'dipesan']);
        }

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil diperbarui!');
    }

    /**
     * Update reservation status
     */
    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
        ]);

        $old_status = $reservasi->status;
        $new_status = $validated['status'];

        // Update reservasi status
        $reservasi->update($validated);

        // Update kamar status based on reservation status
        if ($new_status === 'checked_in') {
            $reservasi->kamar->update(['status' => 'terisi']);
        } elseif ($new_status === 'checked_out' || $new_status === 'cancelled') {
            $reservasi->kamar->update(['status' => 'tersedia']);
        }

        return redirect()->back()->with('success', 'Status reservasi berhasil diperbarui!');
    }

    /**
     * Show print version of reservation
     */
    public function print(Reservasi $reservasi)
    {
        $reservasi->load('kamar');
        return view('admin.reservasi.print', compact('reservasi'));
    }

    /**
     * Delete a reservation
     */
    public function destroy(Reservasi $reservasi)
    {
        // Return kamar status to 'tersedia' when reservation is deleted
        $reservasi->kamar->update(['status' => 'tersedia']);
        
        $reservasi->delete();
        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil dihapus!');
    }

    /**
     * Export reservations to CSV
     */
    public function export()
    {
        $reservasis = Reservasi::with('kamar')->get();

        $csv = "Nomor Reservasi,Nomor Kamar,Nama,Email,Telepon,Check In,Check Out,Status,Catatan\n";

        foreach ($reservasis as $reservasi) {
            $csv .= "{$reservasi->id}";
            $csv .= ",{$reservasi->kamar->nomor_kamar}";
            $csv .= ",{$reservasi->nama}";
            $csv .= ",{$reservasi->email}";
            $csv .= ",{$reservasi->telepon}";
            $csv .= ",{$reservasi->check_in}";
            $csv .= ",{$reservasi->check_out}";
            $csv .= ",{$reservasi->status}";
            $csv .= ",\"" . addslashes($reservasi->catatan) . "\"";
            $csv .= "\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="reservasi-export.csv"');
    }
}