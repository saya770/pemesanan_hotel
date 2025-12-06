<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kamar;
use App\Services\PricingService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::orderByRaw('CAST(nomor_kamar AS UNSIGNED)')->get();
        return view('admin.kamar.index', compact('kamars'));
    }

    public function create()
    {
        $roomTypes = PricingService::getAllRoomTypes();
        $facilities = PricingService::getAllFacilities();
        return view('admin.kamar.create', compact('roomTypes', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamars',
            'tipe_kamar' => 'required|in:Single,Double,Suite',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string|max:50',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:tersedia,terisi,dipesan',
        ]);

        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('kamar', 'public');
            $validated['image_path'] = $imagePath;
        }

        // Convert fasilitas array to array (will be JSON in database)
        $validated['fasilitas'] = $request->input('fasilitas') ? array_values($request->input('fasilitas')) : null;

        // Hitung harga otomatis berdasarkan tipe kamar dan fasilitas
        $validated['harga_per_malam'] = PricingService::calculatePrice(
            $validated['tipe_kamar'],
            $validated['fasilitas'] ?? []
        );

        Kamar::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        $roomTypes = PricingService::getAllRoomTypes();
        $facilities = PricingService::getAllFacilities();
        return view('admin.kamar.edit', compact('kamar', 'roomTypes', 'facilities'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamars,nomor_kamar,' . $id,
            'tipe_kamar' => 'required|in:Single,Double,Suite',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'string|max:50',
            'image_path' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:tersedia,terisi,dipesan',
        ]);

        $kamar = Kamar::findOrFail($id);

        if ($request->hasFile('image_path')) {
            if ($kamar->image_path && \Storage::disk('public')->exists($kamar->image_path)) {
                \Storage::disk('public')->delete($kamar->image_path);
            }
            $imagePath = $request->file('image_path')->store('kamar', 'public');
            $validated['image_path'] = $imagePath;
        }

        // Convert fasilitas array to array
        $validated['fasilitas'] = $request->input('fasilitas') ? array_values($request->input('fasilitas')) : null;

        // Hitung harga otomatis berdasarkan tipe kamar dan fasilitas
        $validated['harga_per_malam'] = PricingService::calculatePrice(
            $validated['tipe_kamar'],
            $validated['fasilitas'] ?? []
        );

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        
        if ($kamar->image_path && \Storage::disk('public')->exists($kamar->image_path)) {
            \Storage::disk('public')->delete($kamar->image_path);
        }
        
        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}

