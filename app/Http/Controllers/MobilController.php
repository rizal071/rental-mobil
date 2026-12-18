<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; 

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $query = Mobil::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('merk_tipe', 'like', "%{$search}%")
                  ->orWhere('plat_nomor', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $mobils = $query->latest()->paginate(10);
        return view('dashboard.mobil.index', compact('mobils'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk_tipe' => 'required|string',
            'plat_nomor' => 'required|string|unique:mobils,plat_nomor',
            'stnk_atas_nama' => 'required|string',
            'no_rangka' => 'nullable|string',
            'harga_jabodetabek' => 'required|numeric',
            'harga_luar_jabodetabek' => 'required|numeric',
            'status' => 'required|in:Tersedia,Disewa,Perawatan',
            'foto_mobil' => 'nullable|image|max:2048',
        ]);

        // Simpan langsung ke folder public/uploads/mobil
        if ($request->hasFile('foto_mobil')) {
            $file = $request->file('foto_mobil');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan file ke folder public/uploads/mobil
            $file->move(public_path('uploads/mobil'), $filename);
            
            // Simpan path relatif ke database
            $validated['foto_mobil'] = 'uploads/mobil/' . $filename;
        }

        Mobil::create($validated);
        return redirect()->back()->with('success', 'Unit armada mobil berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $validated = $request->validate([
            'merk_tipe' => 'required|string',
            'plat_nomor' => 'required|string|unique:mobils,plat_nomor,' . $id,
            'stnk_atas_nama' => 'required|string',
            'no_rangka' => 'nullable|string',
            'harga_jabodetabek' => 'required|numeric',
            'harga_luar_jabodetabek' => 'required|numeric',
            'status' => 'required|in:Tersedia,Disewa,Perawatan',
            'foto_mobil' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_mobil')) {
            // Hapus file lama jika ada di folder public
            if ($mobil->foto_mobil && File::exists(public_path($mobil->foto_mobil))) {
                File::delete(public_path($mobil->foto_mobil));
            }

            // Upload file baru ke folder public/uploads/mobil
            $file = $request->file('foto_mobil');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/mobil'), $filename);
            
            $validated['foto_mobil'] = 'uploads/mobil/' . $filename;
        }

        $mobil->update($validated);
        return redirect()->back()->with('success', 'Data armada mobil berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);
        
        // Hapus file dari folder public jika ada
        if ($mobil->foto_mobil && File::exists(public_path($mobil->foto_mobil))) {
            File::delete(public_path($mobil->foto_mobil));
        }
        
        $mobil->delete();
        return redirect()->back()->with('success', 'Unit mobil berhasil dihapus!');
    }
}