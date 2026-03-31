<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $totalLaporan = Pengaduan::count();
        $totalPending = Pengaduan::where('status', 'Pending')->count();
        $totalProses = Pengaduan::where('status', 'Proses')->count();
        $totalSelesai = Pengaduan::where('status', 'Selesai')->count();
        $totalUser = User::where('role', 'user')->count();

        $pengaduans = Pengaduan::latest()->paginate(10);

        return view('admin.dashboard', compact(
            'totalLaporan',
            'totalPending',
            'totalProses',
            'totalSelesai',
            'totalUser',
            'pengaduans'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        // Hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Pending,Proses,Selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status berhasil diupdate.');
    }
}