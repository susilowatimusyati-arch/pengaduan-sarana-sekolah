<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        // Admin lihat semua, user lihat punya sendiri
        if (Auth::user()->role === 'admin') {
            $pengaduans = Pengaduan::latest()->paginate(10);
        } else {
            $pengaduans = Pengaduan::where('user_id', Auth::id())->latest()->paginate(10);
        }
        return view('pengaduans.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('pengaduans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelapor' => 'required',
            'kelas' => 'required',
            'jenis_sarana' => 'required',
            'lokasi' => 'required',
            'deskripsi_masalah' => 'required',
        ]);

        Pengaduan::create([
            'user_id' => Auth::id(),
            'nama_pelapor' => $request->nama_pelapor,
            'kelas' => $request->kelas,
            'jenis_sarana' => $request->jenis_sarana,
            'lokasi' => $request->lokasi,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'status' => 'Pending',
        ]);

        return redirect()->route('pengaduans.index')->with('success', 'Laporan berhasil dibuat.');
    }

    public function show(Pengaduan $pengaduan)
    {
        // Cek akses: admin atau pemilik laporan
        if (Auth::user()->role !== 'admin' && $pengaduan->user_id !== Auth::id()) {
            abort(403);
        }
        return view('pengaduans.show', compact('pengaduan'));
    }

    public function edit(Pengaduan $pengaduan)
    {
        // Cek akses: admin atau pemilik laporan
        if (Auth::user()->role !== 'admin' && $pengaduan->user_id !== Auth::id()) {
            abort(403);
        }
        return view('pengaduans.edit', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        // Cek akses: admin atau pemilik laporan
        if (Auth::user()->role !== 'admin' && $pengaduan->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'nama_pelapor' => 'required',
            'kelas' => 'required',
            'jenis_sarana' => 'required',
            'lokasi' => 'required',
            'deskripsi_masalah' => 'required',
        ]);

        $pengaduan->update($request->all());
        return redirect()->route('pengaduans.index')->with('success', 'Laporan berhasil diupdate.');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        // Cek akses: admin atau pemilik laporan
        if (Auth::user()->role !== 'admin' && $pengaduan->user_id !== Auth::id()) {
            abort(403);
        }

        $pengaduan->delete();
        return redirect()->route('pengaduans.index')->with('success', 'Laporan berhasil dihapus.');
    }
}