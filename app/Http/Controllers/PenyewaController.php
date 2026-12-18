<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PenyewaController extends Controller
{
    public function index(Request $request)
    {
        $query = Penyewa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dokumen')) {
            if ($request->dokumen == 'ktp') $query->whereNotNull('foto_ktp');
            elseif ($request->dokumen == 'sim') $query->whereNotNull('foto_sim');
            elseif ($request->dokumen == 'lengkap') $query->whereNotNull('foto_ktp')->whereNotNull('foto_sim');
        }

        $penyewas = $query
            ->orderByRaw("status = 'Bermasalah' desc") // blacklist tampil paling atas
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.penyewa.index', compact('penyewas'));
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);
        $validated = $this->simpanFoto($request, $validated);

        if ($validated['status'] === 'Aman') {
            $validated['catatan'] = null;
        }

        Penyewa::create($validated);
        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $penyewa   = Penyewa::findOrFail($id);
        $validated = $this->validasi($request, $penyewa->id);
        $validated = $this->simpanFoto($request, $validated, $penyewa);

        if ($validated['status'] === 'Aman') {
            $validated['catatan'] = null;
        }

        $penyewa->update($validated);
        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $penyewa = Penyewa::findOrFail($id);
        $this->hapusFile($penyewa->foto_ktp);
        $this->hapusFile($penyewa->foto_sim);
        $penyewa->delete();

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil dihapus!');
    }

    // ---------- Helper ----------

    private function validasi(Request $request, $ignoreId = null): array
    {
        return $request->validate([
            'nama'      => 'required|string|max:255',
            'nik'       => 'required|digits:16|unique:penyewas,nik' . ($ignoreId ? ',' . $ignoreId : ''),
            'no_hp'     => 'required|string|max:20',
            'alamat'    => 'required|string',
            'pekerjaan' => 'nullable|string|max:255',
            'status'    => 'required|in:Aman,Bermasalah',
            'catatan'   => 'nullable|string',
            'foto_ktp'  => 'nullable|image|max:2048',
            'foto_sim'  => 'nullable|image|max:2048',
        ], [
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar pada penyewa lain.',
        ]);
    }

    private function simpanFoto(Request $request, array $data, ?Penyewa $lama = null): array
    {
        foreach (['ktp', 'sim'] as $jenis) {
            $field = 'foto_' . $jenis;

            if (! $request->hasFile($field)) {
                unset($data[$field]); // jangan menimpa foto lama dengan null
                continue;
            }

            if ($lama) {
                $this->hapusFile($lama->$field);
            }

            $file     = $request->file($field);
            $filename = time() . '_' . $jenis . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/penyewa/' . $jenis), $filename);
            $data[$field] = 'uploads/penyewa/' . $jenis . '/' . $filename;
        }

        return $data;
    }

    private function hapusFile(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}