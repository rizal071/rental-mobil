<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use App\Models\Spk;
use Illuminate\Http\Request;

class ServisController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after:tgl_mulai',
            'keterangan' => 'nullable|string|max:150',
        ]);

        $adaSpk = Spk::where('mobil_id', $data['mobil_id'])
            ->where('tgl_mulai', '<', $data['tgl_selesai'])
            ->where('tgl_selesai', '>', $data['tgl_mulai'])
            ->exists();

        if ($adaSpk) {
            return back()
                ->withErrors(['mobil_id' => 'Mobil sudah punya reservasi pada tanggal tersebut.'])
                ->withInput();
        }

        Servis::create($data);

        return redirect()->route('spk.index')->with('success', 'Jadwal servis ditambahkan.');
    }

    public function destroy($id)
    {
        Servis::findOrFail($id)->delete();

        return redirect()->route('spk.index')->with('success', 'Jadwal servis dihapus.');
    }
}