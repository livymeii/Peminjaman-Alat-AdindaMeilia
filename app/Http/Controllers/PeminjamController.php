<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        
        $search = $request->input('search');

        
        $alats = Alat::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%");
            })
            ->get();

      
        $riwayats = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjam.dashboard', compact('alats', 'riwayats'));
    }

    public function storePeminjaman(Request $req)
    {
    
        $req->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam minimal hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus setelah tanggal pinjam.',
        ]);

        // ambil data alat
        $alat = Alat::findOrFail($req->alat_id);

        // CEK STOK
        if ($req->jumlah > $alat->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia!');
        }

        // SIMPAN PEMINJAMAN
        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $req->alat_id,
            'jumlah' => $req->jumlah,
            'tanggal_pinjam' => $req->tanggal_pinjam,
            'tanggal_kembali' => $req->tanggal_kembali,
            'status' => 'menunggu',
        ]);

        // KURANGI STOK
        $alat->stok -= $req->jumlah;
        $alat->save();

        return back()->with('success', 'Berhasil Diajukan');
    }
    public function riwayat()
{
    $peminjamans = Peminjaman::with('alat')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('peminjam.riwayat', compact('peminjamans'));
}
}
