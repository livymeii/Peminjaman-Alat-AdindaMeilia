<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();
        return view('petugas.dashboard', compact('peminjamans'));
    }
    public function approve($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $alat = Alat::findOrFail($pinjam->alat_id);

        if ($alat->stok > 0){
            $pinjam->update(['status' => 'disetujui']);
            $alat->decrement('stok');
            return back()->with('success', 'disetujui');
        }
        return back()->with('error', 'Stok Habis!');
    }
    public function reject($id)
    {
        Peminjaman::where('id', $id)->update(['status' => 'ditolak']);
        return back()->with('success', 'ditolak');
    }
    public function return ($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update(['status' => 'kembali', 'tgl_dikembalikan' => now()]);

        Alat::where('id', $pinjam->alat_id)->increment('stok');
        return back()->with('success', 'barang kembali');
    }
}
