<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Tambahkan Facade File untuk hapus gambar lama

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('dashboard.berita.index', compact('beritas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Panduan Utama,Berita & Tips',
            'penulis' => 'required|string',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        // Simpan langsung ke folder public/uploads/berita
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan file ke folder public/uploads/berita
            $file->move(public_path('uploads/berita'), $filename);
            
            // Simpan path relatif ke database
            $validated['gambar'] = 'uploads/berita/' . $filename;
        }

        Berita::create($validated);
        return redirect()->route('admin.berita.index')->with('success', 'Artikel berita berhasil dipublikasikan!');
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'penulis' => 'required|string',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada di folder public
            if ($berita->gambar && File::exists(public_path($berita->gambar))) {
                File::delete(public_path($berita->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan file baru ke public/uploads/berita
            $file->move(public_path('uploads/berita'), $filename);
            
            $validated['gambar'] = 'uploads/berita/' . $filename;
        }

        $berita->update($validated);

        return redirect()->back()->with('success', 'Artikel berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        
        // Hapus file fisik dari folder public jika ada
        if ($berita->gambar && File::exists(public_path($berita->gambar))) {
            File::delete(public_path($berita->gambar));
        }

        $berita->delete();
        return redirect()->route('admin.berita.index')->with('success', 'Artikel berita berhasil dihapus!');
    }
}